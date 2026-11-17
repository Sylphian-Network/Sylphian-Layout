<?php

namespace Sylphian\Layout\XF\Str;

class EmojiFormatter extends XFCP_EmojiFormatter
{
	public function getImageFromShortname(
		string $shortname,
		bool $lazyLoad = false,
		array $formatOptions = []
	): string
	{
		// If forceImage or forceNative is set, we are likely in the editor or a specific menu.
		// In these cases, return the standard output without the tooltip wrapper.
		if (!empty($formatOptions['forceImage']) || !empty($formatOptions['forceNative']))
		{
			return parent::getImageFromShortname($shortname, $lazyLoad, $formatOptions);
		}

		$displayHtml = parent::getImageFromShortname($shortname, $lazyLoad, $formatOptions);

		// If the parent didn't return an image or span, don't try to wrap it.
		if (!str_contains($displayHtml, '<img') && !str_contains($displayHtml, '<span'))
		{
			return $displayHtml;
		}

		$emojiName = $this->getEmojiNameFromShortname($shortname);
		$title = $emojiName . ' ' . $shortname;

		$previewHtml = parent::getImageFromShortname($shortname, false, $formatOptions);
		$previewHtml = str_replace('class="smilie', 'class="smilie smilie--preview', $previewHtml);
		$previewHtml = preg_replace('/ (title|data-xf-init|data-content)="[^"]*"/', '', $previewHtml);

		$tooltipContent = '<div class="smilieTooltip">'
			. '<div class="smilieTooltip-text"><strong>' . htmlspecialchars($emojiName) . '</strong>'
			. '<div class="smilieTooltip-replace">' . htmlspecialchars($shortname) . '</div>'
			. '</div>'
			. '<div class="smilieTooltip-previewWrap">' . $previewHtml . '</div>'
			. '</div>';

		return '<span class="smilieWrapper" title="' . htmlspecialchars($title) . '" '
			. 'data-xf-init="tooltip" data-html="true" '
			. 'data-content="' . htmlspecialchars($tooltipContent, ENT_QUOTES) . '">'
			. $displayHtml
			. '</span>';
	}
}
