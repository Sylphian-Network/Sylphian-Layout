<?php

namespace Sylphian\Layout\XF\Admin\Controller;

use Sylphian\Layout\Admin\GroupsAddOnsByVendor;
use XF\Mvc\Reply\View;

class IndexController extends XFCP_IndexController
{
	use GroupsAddOnsByVendor;

	public function actionIndex()
	{
		$reply = parent::actionIndex();

		if ($reply instanceof View && is_array($reply->getParam('installedAddOns')))
		{
			$reply->setParam('installedAddOnsByVendor', $this->groupAddOnsByVendor($reply->getParam('installedAddOns')));
		}

		return $reply;
	}
}
