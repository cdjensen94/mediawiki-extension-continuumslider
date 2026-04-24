<?php
namespace ContinuumUniverses\ContinuumSlider;
use MediaWiki\MediaWikiServices;
class Hooks {
    public static function onRegistration(): void {
		$config = MediaWikiServices::getInstance()->getMainConfig();

		if ( !$config->get( 'ContinuumPoweredByBadges' ) ) {
			return;
		}


		$scriptPath = $GLOBALS['wgScriptPath'] ?? '';
		$base = rtrim( $scriptPath, '/' ) . '/extensions/ContinuumSlider/resources/assets';

		$GLOBALS['wgFooterIcons']['poweredby'] ??= [];

		$GLOBALS['wgFooterIcons']['poweredby']['continuum-universes'] = [
			'src' => "$base/poweredby-continuum.svg",
			'url' => 'https://continuum-universes.com/',
			'alt' => 'Powered by Continuum',
		];
	}
}
