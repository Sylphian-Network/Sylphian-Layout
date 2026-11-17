<?php

namespace Sylphian\Layout\XF\Admin\Controller;

use XF\AddOn\AddOn;
use XF\Mvc\Reply\View;

class AddOnController extends XFCP_AddOnController
{
	public function actionIndex()
	{
		$reply = parent::actionIndex();

		if ($reply instanceof View && is_array($reply->getParam('installed')))
		{
			$reply->setParam('installedByVendor', $this->groupAddOnsByVendor($reply->getParam('installed')));
		}

		return $reply;
	}

	/**
	 * @param AddOn[] $addOns
	 *
	 * @return array<string, AddOn[]>
	 */
	protected function groupAddOnsByVendor(array $addOns): array
	{
		$grouped = [];

		foreach ($addOns AS $id => $addOn)
		{
			$vendor = explode('/', $id, 2)[0];
			$grouped[$vendor][$id] = $addOn;
		}

		ksort($grouped, SORT_NATURAL | SORT_FLAG_CASE);

		return $grouped;
	}
}
