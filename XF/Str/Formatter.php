<?php

namespace Sylphian\Layout\XF\Str;

use XF\Template\Templater;

class Formatter extends XFCP_Formatter
{
	public function getSmilieHtml(int $id, array $smilie, int $textOffset = 0, string $format = 'default'): string
	{
		// If it's NOT the default format (e.g., it's 'rte' for editor or 'emoji-only'),
		// return the standard XenForo output without our custom tooltip.
		if ($format !== 'default')
		{
			return parent::getSmilieHtml($id, $smilie, $textOffset, $format);
		}

		$smilieTitle = htmlspecialchars($smilie['title']);

		$smilieText = $smilie['smilieText'][$textOffset] ?? null;
		if (!is_string($smilieText))
		{
			$smilieText = reset($smilie['smilieText']);
		}
		$smilieText = htmlspecialchars($smilieText);

		$pather = $this->smilieHtmlPather;

		$displayHtml = '';
		$previewHtml = '';

		if (empty($smilie['image_url']))
		{
			// Emoji (shortname-backed) path
			$shortname = $smilie['emoji_shortname'];
			$emojiInfo = $this->getEmojiFormatter()->getInfoFromShortname($shortname, [
				'forceImage' => $format === 'rte',
			]);

			if ($emojiInfo['image'])
			{
				$url = htmlspecialchars($emojiInfo['image']);
				$size = (int) $emojiInfo['size'];

				$displayHtml = '<img src="' . $url . '" class="smilie smilie--emoji"'
					. ' loading="lazy" width="' . $size . '" height="' . $size . '"'
					. ' alt="' . $smilieText . '" data-smilie="' . $id . '" data-shortname="' . $smilieText . '" />';

				$previewHtml = '<img src="' . $url . '" class="smilie smilie--emoji smilie--preview"'
					. ' width="' . $size . '" height="' . $size . '" alt="' . $smilieText . '" />';
			}
			else
			{
				$text = htmlspecialchars($emojiInfo['text']);
				$displayHtml = '<span class="smilie smilie--emoji" data-smilie="' . $id . '" data-shortname="' . $smilieText . '">' . $text . '</span>';
				$previewHtml = '<span class="smilie smilie--emoji smilie--preview">' . $text . '</span>';
			}
		}
		else if (empty($smilie['sprite_params']))
		{
			// Image smilie (non-sprite)
			$url = htmlspecialchars($pather ? $pather($smilie['image_url'], 'base') : $smilie['image_url']);
			$srcSet = '';
			if (!empty($smilie['image_url_2x']))
			{
				$url2x = htmlspecialchars($pather ? $pather($smilie['image_url_2x'], 'base') : $smilie['image_url_2x']);
				$srcSet = ' srcset="' . $url . ' 1x, ' . $url2x . ' 2x"';
			}

			$displayHtml = '<img src="' . $url . '"' . $srcSet . ' class="smilie" loading="lazy" alt="' . $smilieText . '" data-shortname="' . $smilieText . '" />';
			$previewHtml = '<img src="' . $url . '" class="smilie smilie--preview" alt="' . $smilieText . '" />';
		}
		else
		{
			// Sprite smilie
			$displayHtml = '<img src="' . Templater::TRANSPARENT_IMG_URI . '"'
				. ' class="smilie smilie--sprite smilie--sprite' . $id . '"'
				. ' alt="' . $smilieText . '" loading="lazy" data-shortname="' . $smilieText . '" />';

			$previewHtml = '<img src="' . Templater::TRANSPARENT_IMG_URI . '"'
				. ' class="smilie smilie--sprite smilie--sprite' . $id . ' smilie--preview"'
				. ' alt="" aria-hidden="true" />';
		}

		$tooltipContent = '<div class="smilieTooltip">'
			. '<div class="smilieTooltip-text"><strong>' . $smilieTitle . '</strong>'
			. ($smilieText !== '' ? '<div class="smilieTooltip-replace">' . $smilieText . '</div>' : '')
			. '</div>'
			. '<div class="smilieTooltip-previewWrap">' . $previewHtml . '</div>'
			. '</div>';

		return '<span class="smilieWrapper" title="' . $smilieTitle . ' ' . $smilieText . '" data-xf-init="tooltip" data-html="true" data-content="' . htmlspecialchars($tooltipContent, ENT_QUOTES) . '" >' . $displayHtml . '</span>';
	}
}
