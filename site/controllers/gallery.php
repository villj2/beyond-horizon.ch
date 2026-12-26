<?php

return function($site, $pages, $page) {

	$debug = "";

	// Get all CMS continent entries
	$continents = page('posts')->children()->sortBy('sort', 'desc');

	$qsContinents = mapFilterCodes($_GET['continents'] ?? null);
	$qsCountries = mapFilterCodes($_GET['countries'] ?? null);

	$countries = array();
	$continentDict = array();
	$showInstructions = true;
	$galleryEntriesHtml = "";

	// Loop over CONTINENTS
	foreach($continents as $continent)
	{
		$continentUID = strtolower($continent->uid());
		$continentDict[$continentUID."-hasEntries"] = $continent->children()->visible()->count() > 0 ? 'has-entries' : '';
		$continentDict[$continentUID."-url"] = createContinentURL($continentUID, $qsContinents, $qsCountries); // Method declared in /plugins/pages-methods.php

		$continentTitleWritten = false;

		// Check if looped continent exists in selected continents (from map)
		if(in_array($continentUID, $qsContinents))
		{
			$showInstructions = false;

			$continentDict[$continentUID."-isActive"] = "active";

			// Get all COUNTRIES from selected continent
			foreach($continent->children()->visible()->sortBy('sort', 'desc') as $country)
			{
				$countryCode = strtolower($country->countrycode());
				$countrySelected = in_array($countryCode, $qsCountries);
				$countryDict = array();
				$countryDict["title"] = $country->title();
				$countryDict["url"] = createCountryURL($countryCode, $qsCountries, $qsContinents); // Method declared in /plugins/pages-methods.php
				$countryDict["active"] = $countrySelected ? "active" : "";

				array_push($countries, $countryDict);

				// Get galleries from selected country
				if($countrySelected)
				{
					if(!$continentTitleWritten)
					{
						$continentTitleWritten = true;
						$galleryEntriesHtml .= '<div class="row"><div class="col-12"><h1>' . $continent->titlefrontend() . '</h1>';
					}

					foreach($country->children()->visible()->sortBy('sort', 'desc') as $post)
					{
						$galleryEntriesHtml .= '<div class="gallery-title-container">
													<h2>' . $post->title() . '</h2>
													<h4>' . $country->title() . '</h4>';

						if(!$post->picsonly()->bool())
						{
							$galleryEntriesHtml .= '<a href="'. $post->url() . '" target="_self" title="Zum Beitrag">
														<img src="/assets/images/link.png">
													</a>';
						}

						$galleryEntriesHtml .= '</div>
												<div class="grid">
													<div class="grid-sizer"></div>
													<div class="gutter-sizer"></div>';

						$gallery = $post->children()->filterBy('intendedTemplate', 'postgallery');

						$galleryEntriesHtml .= snippet('gallery-images', ['gallery' => $gallery, 'panoramas' => true], true);

						// Close grid div
						$galleryEntriesHtml .= "</div>";
					}
				}
			}

			if($continentTitleWritten)
			{
				$galleryEntriesHtml .= "</div></div>";
			}
		}
		else
		{
			$continentDict[$continentUID."-isActive"] = "";
		}

	}


	return compact('continentDict', 'countries', 'galleryEntriesHtml', 'showInstructions', 'debug');
};