<?php

namespace Sylphian\Layout\XF\Template;

class Templater extends XFCP_Templater
{
	public function fnReaction($templater, &$escape, array $config)
	{
		$displayHtml = parent::fnReaction($templater, $escape, $config);

		if (!$displayHtml || !is_string($displayHtml))
		{
			return $displayHtml;
		}

		$reactionId = $config['id'];
		if (!is_int($reactionId) && isset($reactionId['reaction_id']))
		{
			$reactionId = $reactionId['reaction_id'];
		}

		if (!$reactionId)
		{
			return $displayHtml;
		}

		$reactionCache = $this->app->container('reactions');
		if (!isset($reactionCache[$reactionId]))
		{
			return $displayHtml;
		}
		$reaction = $reactionCache[$reactionId];

		$reactionTitle = (string) $this->func('reaction_title', [$reactionId]);

		$previewHtml = '';
		if (!empty($reaction['emoji_shortname']))
		{
			$emojiFormatter = $this->app->stringFormatter()->getEmojiFormatter();
			$emojiInfo = $emojiFormatter->getInfoFromShortname($reaction['emoji_shortname'], ['forceImage' => true]);
			$url = htmlspecialchars($emojiInfo['image']);
			$size = $emojiInfo['size'];
			$previewHtml = '<img src="' . $url . '" width="' . $size . '" height="' . $size . '" class="reaction-image reaction-image--emoji smilie--preview" alt="" />';
		}
		else if (empty($reaction['sprite_params']))
		{
			$pather = $this->pather;
			$url = htmlspecialchars($pather ? $pather($reaction['image_url'], 'base') : $reaction['image_url']);
			$previewHtml = '<img src="' . $url . '" class="reaction-image smilie--preview" alt="" />';
		}
		else
		{
			// Include the specific reaction-sprite--X class
			$previewHtml = '<img src="' . self::TRANSPARENT_IMG_URI . '" '
				. 'width="22" height="22" '
				. 'class="reaction-sprite reaction-sprite--' . $reactionId . ' smilie--preview" alt="" />';
		}

		$tooltipContent = '<div class="smilieTooltip">'
			. '<div class="smilieTooltip-text"><strong>' . htmlspecialchars($reactionTitle) . '</strong></div>'
			. '<div class="smilieTooltip-previewWrap">' . $previewHtml . '</div>'
			. '</div>';

		return '<span class="smilieWrapper" title="' . htmlspecialchars($reactionTitle) . '" '
			. 'data-xf-init="tooltip" data-html="true" '
			. 'data-content="' . htmlspecialchars($tooltipContent, ENT_QUOTES) . '">'
			. $displayHtml
			. '</span>';
	}
}
