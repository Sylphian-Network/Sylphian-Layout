<?php

namespace Sylphian\Layout\Admin;

use XF\AddOn\AddOn;

trait GroupsAddOnsByVendor
{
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
