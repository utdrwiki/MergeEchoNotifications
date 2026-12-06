<?php

namespace MediaWiki\Extension\MergeEchoNotifications;

use MediaWiki\Extension\Notifications\Hooks\BeforeCreateEchoEventHook;

class Hooks implements BeforeCreateEchoEventHook {
	/** @inheritDoc */
	public function onBeforeCreateEchoEvent(
		array &$notifications,
		array &$notificationCategories,
		array &$notificationIcons
	): void {
		foreach ( $notifications as &$notificationConfig ) {
			$notificationConfig['section'] = 'alert';
		}
	}
}
