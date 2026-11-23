<?php

namespace Sylphian\Layout\XF\Admin\Controller;

use Sylphian\Layout\Admin\GroupsAddOnsByVendor;
use XF\Mvc\Reply\View;

class AddOnController extends XFCP_AddOnController
{
	use GroupsAddOnsByVendor;

	public function actionIndex()
	{
		$reply = parent::actionIndex();

		if ($reply instanceof View && is_array($reply->getParam('installed')))
		{
			$reply->setParam('installedByVendor', $this->groupAddOnsByVendor($reply->getParam('installed')));
		}

		return $reply;
	}
}
