((window, document) =>
{
	'use strict'

	/**
	 * Hover tooltip for smilies, emoji and reaction summaries, showing the name, the text that
	 * produces it and an enlarged copy. Built on first hover, so it costs nothing in the page HTML
	 * and also covers content inserted later by AJAX.
	 */
	XF.SylphianSmilieTooltip = {
		selector: '.bbWrapper .smilie, .reactionSummary .reaction-image, .reactionSummary .reaction-sprite',
		excludeSelector: '.fr-box, [contenteditable], .tooltip, .menu',
		dataKey: 'sylphian-smilie-tooltip',

		init ()
		{
			const pointerEnter = XF.supportsPointerEvents() ? 'pointerover' : 'mouseover'
			XF.on(document, pointerEnter, this.onPointerEnter.bind(this), { passive: true })
		},

		onPointerEnter (e)
		{
			if (!(e.target instanceof Element))
			{
				return
			}

			const target = e.target.closest(this.selector)
			if (!target || XF.DataStore.get(target, this.dataKey) || target.closest(this.excludeSelector))
			{
				return
			}

			XF.DataStore.set(target, this.dataKey, true)

			const shortname = target.getAttribute('data-shortname') || ''
			const name = this.getName(target, shortname)
			if (!name)
			{
				return
			}

			// Removing the title stops the browser drawing its own tooltip over this one.
			target.setAttribute('data-original-title', target.getAttribute('title') || '')
			target.removeAttribute('title')

			const tooltip = new XF.TooltipElement(() => this.getContent(target, name, shortname), {
				extraClass: 'tooltip--basic tooltip--smilie tooltip--noninteractive',
				html: true,
			})
			const trigger = new XF.TooltipTrigger(target, tooltip, { trigger: 'hover' })
			trigger.init()

			// The trigger's own listeners were added after this event fired, so start it by hand.
			trigger.mouseEnter(e)
		},

		/**
		 * XF titles smilies and emoji as "Name    :shortname:"; reactions are titled with the name alone.
		 */
		getName (target, shortname)
		{
			let title = (target.getAttribute('title') || '').trim()

			if (shortname && title.endsWith(shortname))
			{
				title = title.slice(0, -shortname.length).trim()
			}

			return title || shortname
		},

		getContent (target, name, shortname)
		{
			const content = XF.createElement('div', { className: 'smiliePreview' })

			const text = XF.createElement('div', { className: 'smiliePreview-text' })
			text.append(XF.createElement('strong', { textContent: name }))

			if (shortname && shortname !== name)
			{
				text.append(XF.createElement('div', {
					className: 'smiliePreview-shortname',
					textContent: shortname,
				}))
			}

			content.append(text)

			const image = this.getPreviewImage(target)
			if (image)
			{
				content.append(image)
			}

			return content
		},

		/**
		 * Images are resized so the browser samples their full-resolution source; sprites and
		 * native emoji text cannot be, so they are scaled with a transform instead.
		 */
		getPreviewImage (target)
		{
			const width = target.offsetWidth
			const height = target.offsetHeight
			const size = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--sylSmiliePreviewSize'))

			if (!width || !height || !size)
			{
				return null
			}

			const scale = Math.max(1, size / Math.max(width, height))
			const wrap = XF.createElement('div', { className: 'smiliePreview-image' })
			wrap.style.width = Math.round(width * scale) + 'px'
			wrap.style.height = Math.round(height * scale) + 'px'

			const clone = target.cloneNode(true)
			clone.removeAttribute('data-original-title')
			clone.removeAttribute('loading')
			clone.setAttribute('aria-hidden', 'true')
			clone.style.maxWidth = 'none'
			clone.style.maxHeight = 'none'

			const isSprite = target.matches('.smilie--sprite, .reaction-sprite')

			if (target.tagName === 'IMG' && !isSprite)
			{
				clone.style.width = wrap.style.width
				clone.style.height = wrap.style.height
				wrap.append(clone)
				return wrap
			}

			clone.style.width = width + 'px'
			clone.style.height = height + 'px'
			clone.style.transform = 'scale(' + scale + ')'
			clone.classList.add('smiliePreview-scaled')

			const reaction = target.closest('.reaction')
			if (target.matches('.reaction-sprite') && reaction)
			{
				// Reaction sprite positions are only defined under their .reaction--{id} parent.
				const context = XF.createElement('span', {
					className: Array.from(reaction.classList)
						.filter(cls => /^reaction(--(\d+|small|medium))?$/.test(cls))
						.join(' '),
				})
				context.append(clone)
				wrap.append(context)
			}
			else
			{
				wrap.append(clone)
			}

			return wrap
		},
	}

	XF.SylphianSmilieTooltip.init()
})(window, document)
