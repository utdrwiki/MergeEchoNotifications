<?php

namespace MediaWiki\Extension\MergeEchoNotifications\Tests\Integration;

use MediaWiki\Extension\Notifications\Mapper\EventMapper;
use MediaWiki\Tests\Api\ApiTestCase;
use Wikimedia\Rdbms\IMaintainableDatabase;

/**
 * @group MergeEchoNotifications
 * @group Thanks
 * @group Database
 * @covers \MediaWiki\Extension\MergeEchoNotifications\Hooks
 */
class ThanksNotificationTest extends ApiTestCase {

	protected function getSchemaOverrides( IMaintainableDatabase $db ) {
		$sqlDir = MW_INSTALL_PATH . '/extensions/Echo/sql/' . $db->getType();
		return [
			'scripts' => [ "$sqlDir/tables-generated.sql" ],
			'create' => [ 'echo_event', 'echo_notification', 'echo_email_batch', 'echo_target_page' ],
		];
	}

	public function testThanksNotificationUsesAlertSection(): void {
		$this->getExistingTestPage( 'Seed revision for thanks test' );
		$recipient = $this->getTestUser()->getUser();
		$sender = $this->getTestSysop()->getUser();
		$page = $this->getNonexistingTestPage( 'Thanks notification test page' );
		$status = $this->editPage( $page, 'Thanks notification test', '', NS_MAIN, $recipient );
		$this->assertStatusGood( $status );

		$this->overrideConfigValue( 'EchoUseJobQueue', false );
		$this->doApiRequestWithToken( [
			'action' => 'thank',
			'rev' => $status->getNewRevision()->getId(),
		], null, $sender );

		$events = ( new EventMapper() )->fetchByPage( $page->getId(), 'edit-thank' );
		$this->assertCount( 1, $events );
		$this->assertSame( 'edit-thank', $events[0]->getCategory() );
		$this->assertSame( 'alert', $events[0]->getSection() );
	}
}
