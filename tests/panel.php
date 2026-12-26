<?php
// CLI only. Use temporary accounts, thumbnails and session data.
if (PHP_SAPI !== 'cli') exit;
chdir(dirname(__DIR__));
$save = ($argv[1] ?? '') === 'save';
if ($save) {
    $_POST = ['title' => 'Test journey', 'imagemapintro' => "First\r\nSecond", 'imagemap' => 'Map'];
} else {
    $_GET['q'] = 'Reisen';
}
$_SERVER = array_merge($_SERVER, [
    'HTTP_HOST'=>'localhost', 'SERVER_NAME'=>'localhost', 'SERVER_PORT'=>80,
    'SERVER_ADDR'=>'127.0.0.1', 'REMOTE_ADDR'=>'127.0.0.1', 'REQUEST_METHOD'=>'GET',
    'REQUEST_URI'=>'/panel/pages/journey/edit', 'SCRIPT_NAME'=>'/panel/index.php',
    'SCRIPT_FILENAME'=>getcwd().'/panel/index.php', 'DOCUMENT_ROOT'=>getcwd(),
]);
$dir = sys_get_temp_dir() . '/bh-panel-' . bin2hex(random_bytes(8));
if (!mkdir($dir, 0700)) throw new RuntimeException('Cannot create test directory');
session_save_path($dir);
file_put_contents("$dir/fixture.php", "username: fixture\nrole: admin\nemail: test@example.invalid\nlanguage: en\n");
register_shutdown_function(function () use ($dir) {
    session_write_close();
    if (realpath($dir) === realpath(sys_get_temp_dir()) . DIRECTORY_SEPARATOR . basename($dir)) {
        Dir::remove($dir);
    }
});
$errors = [];
set_error_handler(function ($level, $message, $file, $line) use (&$errors) {
    $key = substr($file, strlen(getcwd())+1) . ":$line $message";
    if (!isset($errors[$key])) fwrite(STDERR, "$key\n");
    $errors[$key] = true;
    return true;
});
define('DS', DIRECTORY_SEPARATOR);
require 'kirby/bootstrap.php';
require 'panel/app/bootstrap.php';
$kirby = kirby();
$kirby->roots()->accounts = $dir;
$kirby->roots()->thumbs = "$dir/thumbs";
$kirby->roots()->avatars = "$dir/avatars";
$kirby->roots()->cache = "$dir/cache";
if ($save) {
    $kirby->roots()->content = "$dir/content";
    mkdir("$dir/content/journey", 0700, true);
    copy('content/site.txt', "$dir/content/site.txt");
    copy('content/3-journey/journey.txt', "$dir/content/journey/journey.txt");
}
$kirby->urls()->index = 'http://localhost';
$panel = new class($kirby, getcwd().'/panel') extends Kirby\Panel {
    public function user($username = null) {
        return parent::user($username ?? 'fixture');
    }
};
$panel->translation()->load();
if ($save) {
    $page = $panel->page('journey');
    if (realpath($page->textfile()) !== realpath("$dir/content/journey/journey.txt")
        || !is_file("$dir/content/journey/journey.txt")) throw new RuntimeException('Unexpected test path');
    $form = $page->form('edit', null);
    $form->validate();
    if (!$form->isValid()) throw new RuntimeException('Validation failed');
    $page->update($form->serialize());
    if ((string)$page->title() !== 'Test journey' || (string)$page->imagemapintro() !== "First\nSecond") {
        throw new RuntimeException('Saved values do not match');
    }
    echo "Journey save and reload passed\n";
    exit($errors ? 1 : 0);
}
ob_start();
$panel->launch();
$journey = ob_get_clean();
if (!str_contains($journey, 'form-blueprint-journey') || !str_contains($journey, 'name="imagemap"')) {
    throw new RuntimeException('Journey editor fields missing');
}
$_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
ob_start();
$panel->launch();
$ajax = json_decode(ob_get_clean(), true, 512, JSON_THROW_ON_ERROR);
unset($_SERVER['HTTP_X_REQUESTED_WITH']);
if (!str_contains($ajax['content'], 'form-blueprint-journey')) throw new RuntimeException('Journey AJAX failed');
foreach (['pages','files','subpages','dashboard','options','users','search'] as $controller) {
    require_once "panel/app/controllers/$controller.php";
}
$pages = new PagesController();
$checks = [];
foreach ($panel->site()->index() as $page) {
    $checks['edit/' . $page->id()] = function () use ($pages, $page) {
        $form = $page->form('edit', null);
        $form->validate();
        $form->serialize();
        $html = (string)$pages->edit($page->id());
        if (!str_contains($html, 'form-blueprint-')) throw new Exception('Editor missing');
        return $html;
    };
}
$editors = count($checks);
$checks += [
    'search' => fn() => (new SearchController())->results(),
    'dashboard' => fn() => (new DashboardController())->index(),
    'options' => fn() => (new OptionsController())->index(),
    'subpages' => fn() => (new SubpagesController())->index('journey'),
    'add' => fn() => $pages->add('journey'),
    'url' => fn() => $pages->url('journey'),
    'toggle' => fn() => $pages->toggle('journey'),
    'context' => fn() => $pages->context('journey'),
    'template' => fn() => $pages->template('journey'),
    'files' => fn() => (new FilesController())->index('home'),
    'file' => fn() => (new FilesController())->edit('home','about_totoro.jpg'),
    'users' => fn() => (new UsersController())->index(),
    'user' => fn() => (new UsersController())->edit('fixture'),
    'new-user' => fn() => (new UsersController())->add(),
];
foreach ($checks as $name => $render) {
    $depth = ob_get_level();
    try {
        $html = (string)$render();
        if (!str_contains($html, '<')) throw new Exception('Empty render');
    } catch (Throwable $e) {
        while (ob_get_level() > $depth) ob_end_clean();
        $errors[$name] = true;
        fwrite(STDERR, "$name: ".$e->getMessage().' '.$e->getFile().':'.$e->getLine()."\n");
    }
}
printf("%d page editors, %d other views, %d errors\n", $editors, count($checks)-$editors, count($errors));
exit($errors ? 1 : 0);
