# Kirby

Kirby is a file-based CMS.
Easy to setup. Easy to use. Flexible as hell.

## Trial

You can try Kirby on your local machine or on a test
server as long as you need to make sure it is the right
tool for your next project.

## Buy a license

You can purchase your Kirby license at
<http://getkirby.com/buy>

A Kirby license is valid for a single domain. You can find
Kirby's license agreement here: <http://getkirby.com/license>

## The Starterkit

Kirby's Starterkit comes with a small demo website and a fully
configured panel. Feel free to modify it and play with it as
much as you like.

## The Panel

You can find the login for Kirby's admin interface at
http://yourdomain.com/panel. You will be guided through the signup
process for your first user, when you visit the panel
for the first time.

## Installation

Kirby does not require a database, which makes it very easy to
install. Just copy Kirby's files to your server and visit the
URL for your website in the browser.

**Please check if the invisible .htaccess file has been
copied to your server correctly**

### Requirements

This project targets PHP 8.3 with mbstring, GD and fileinfo. The bundled
Kirby CMS and Panel 2.3.1 contain local compatibility changes. Replacing
either directory with a stock release will overwrite those changes.

Run `git lfs pull` after cloning to fetch the photos. On Apache, enable
mod_rewrite and allow the project's .htaccess rules.

Run `php tests/render.php` from the repository root with PHP 8.3 CLI.
The test renders public pages, all travel posts, a missing page and the
Panel login form in separate processes. Kirby needs readable content
and a writable site/accounts directory for the login form. The test
doesn't sign in or submit forms.

Run `php tests/panel.php` to render the Journey editor through the Panel
router in HTML and AJAX modes, then check all page editors and other admin
views. This CLI test uses a temporary account fixture and regenerates
thumbnails in a temporary directory. It needs a writable local checkout
because the Panel hides forms for read-only pages.

Run `php tests/panel.php save` to check validation, saving and reloading
on a temporary copy of Journey. Neither test requires a login.

### Download

You can download the latest version of the Starterkit
from http://download.getkirby.com

### With Git

If you are familiar with Git, you can clone Kirby's
Starterkit repository from Github.

    git clone https://github.com/getkirby/starterkit.git

## Documentation
<http://getkirby.com/docs>

## Issues and feedback

If you have a Github account, please report issues
directly on Github:

- <https://github.com/getkirby/kirby/issues>
- <https://github.com/getkirby/panel/issues>
- <https://github.com/getkirby/starterkit/issues>

Otherwise you can use Kirby's forum: http://getkirby.com/forum
or send us an email: <support@getkirby.com>

## Support
<http://getkirby.com/support>

## Copyright

© 2009-2016 Bastian Allgeier (Bastian Allgeier GmbH)
<http://getkirby.com>
