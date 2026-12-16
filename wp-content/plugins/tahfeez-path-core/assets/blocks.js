(function (wp) {
	'use strict';

	if (!wp || !wp.blocks || !wp.element || !wp.blockEditor || !wp.components) {
		return;
	}

	var registerBlockType = wp.blocks.registerBlockType;
	var getBlockType = wp.blocks.getBlockType;
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;
	var useMemo = wp.element.useMemo;
	var useRef = wp.element.useRef;

	var blockEditor = wp.blockEditor;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var BlockControls = blockEditor.BlockControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;

	var components = wp.components;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var CheckboxControl = components.CheckboxControl;
	var Button = components.Button;
	var ButtonGroup = components.ButtonGroup;
	var BaseControl = components.BaseControl;
	var ToolbarGroup = components.ToolbarGroup;
	var ToolbarButton = components.ToolbarButton;
	var Spinner = components.Spinner;
	var Notice = components.Notice;

	var ServerSideRender = wp.serverSideRender?.ServerSideRender || (
		typeof wp.serverSideRender === 'function'
			? wp.serverSideRender
			: wp.serverSideRender && wp.serverSideRender.default
				? wp.serverSideRender.default
				: components.ServerSideRender);

	var useSelectHook = wp.data && typeof wp.data.useSelect === 'function' ? wp.data.useSelect : null;

	var lib = window.tpLibrary || {};
	var blockMetaMap = lib.blocks && typeof lib.blocks === 'object' ? lib.blocks : {};
	var records = lib.records && typeof lib.records === 'object' ? lib.records : {};
	var programRecords = Array.isArray(records.programs) ? records.programs : [];
	var teacherRecords = Array.isArray(records.teachers) ? records.teachers : [];

	var BLOCK_FEATURES = {
		hero: { copy: true, image: true, cta: true, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		cinema: { copy: true, image: true, cta: true, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		cards: { copy: true, image: false, cta: false, items: true, itemMediaLinks: true, recordsKey: null, programSelect: false },
		feature: { copy: true, image: true, cta: true, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		steps: { copy: true, image: false, cta: false, items: true, itemMediaLinks: false, recordsKey: null, programSelect: false },
		pricing: { copy: true, image: false, cta: false, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		statistics: { copy: true, image: false, cta: false, items: true, itemMediaLinks: false, recordsKey: null, programSelect: false },
		testimonials: { copy: true, image: false, cta: false, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		faq: { copy: true, image: false, cta: false, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		whatsapp: { copy: true, image: false, cta: true, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		booking: { copy: true, image: false, cta: true, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		guarantee: { copy: true, image: false, cta: false, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		divider: { copy: false, image: false, cta: false, items: false, itemMediaLinks: false, recordsKey: null, programSelect: false },
		books: { copy: true, recordsKey: 'books' },
		collection: { copy: true, recordsKey: 'books' },
		programs: { copy: true, image: false, cta: false, items: false, itemMediaLinks: false, recordsKey: 'programs', programSelect: false },
		teachers: { copy: true, image: false, cta: false, items: false, itemMediaLinks: false, recordsKey: 'teachers', programSelect: false },
		trial: { copy: true, image: false, cta: false, items: false, itemMediaLinks: false, recordsKey: null, programSelect: true }
	};

	function toBool(val) {
		return val === true || val === 1 || val === '1' || val === 'true';
	}

	function t(isAr, enText, arText) {
		return isAr ? arText : enText;
	}

	// Shared preview language state synchronized across all tp/* block instances.
	var currentPreviewLang = toBool(lib.arabic) ? 'ar' : 'en';
	var langListeners = [];

	function setSharedPreviewLang(nextLang) {
		var normalized = nextLang === 'ar' ? 'ar' : 'en';
		if (normalized === currentPreviewLang) {
			return;
		}
		currentPreviewLang = normalized;
		langListeners.slice().forEach(function (listener) {
			listener(normalized);
		});
	}

	function useSharedPreviewLang() {
		var state = useState(currentPreviewLang);
		var lang = state[0];
		var setLang = state[1];

		useEffect(function () {
			if (lang !== currentPreviewLang) {
				setLang(currentPreviewLang);
			}
			langListeners.push(setLang);
			return function () {
				var idx = langListeners.indexOf(setLang);
				if (idx !== -1) {
					langListeners.splice(idx, 1);
				}
			};
		}, []);

		return [lang, setSharedPreviewLang];
	}

	// Listen to the post-level #tp_ar_page checkbox via delegated events so dynamic metabox mounts work.
	if (typeof document !== 'undefined') {
		document.addEventListener('change', function (event) {
			var target = event && event.target;
			if (target && target.id === 'tp_ar_page' && target.type === 'checkbox') {
				setSharedPreviewLang(target.checked ? 'ar' : 'en');
			}
		});
	}

	function useAttachment(imageId) {
		if (!useSelectHook) {
			return null;
		}
		return useSelectHook(function (select) {
			if (!imageId || !select) {
				return null;
			}
			var core = select('core');
			if (!core) {
				return null;
			}
			if (typeof core.getMedia === 'function') {
				return core.getMedia(imageId);
			}
			if (typeof core.getEntityRecord === 'function') {
				return core.getEntityRecord('postType', 'attachment', imageId);
			}
			return null;
		}, [imageId]);
	}

	function getMediaPreviewUrl(media) {
		if (!media || typeof media !== 'object') {
			return '';
		}
		if (media.sizes) {
			if (media.sizes.medium && media.sizes.medium.url) {
				return media.sizes.medium.url;
			}
			if (media.sizes.thumbnail && media.sizes.thumbnail.url) {
				return media.sizes.thumbnail.url;
			}
		}
		if (media.media_details && media.media_details.sizes) {
			var sizes = media.media_details.sizes;
			if (sizes.medium && sizes.medium.source_url) {
				return sizes.medium.source_url;
			}
			if (sizes.thumbnail && sizes.thumbnail.source_url) {
				return sizes.thumbnail.source_url;
			}
		}
		return media.url || media.source_url || '';
	}

	function getMediaAlt(media) {
		if (!media || typeof media !== 'object') {
			return '';
		}
		if (media.alt) {
			return media.alt;
		}
		if (media.alt_text) {
			return media.alt_text;
		}
		if (media.title && typeof media.title === 'object' && media.title.rendered) {
			return media.title.rendered;
		}
		if (typeof media.title === 'string') {
			return media.title;
		}
		return media.filename || '';
	}

	function PreviewLoading() {
		var state = useSharedPreviewLang();
		var isAr = state[0] === 'ar';
		return el('div', {
			className: 'tp-block-preview__loading',
			style: {
				display: 'flex',
				alignItems: 'center',
				justifyContent: 'center',
				gap: '8px',
				padding: '24px 16px',
				minHeight: '72px',
				border: '1px dashed #c3c4c7',
				borderRadius: '6px',
				color: '#50575e',
				background: '#f6f7f7'
			}
		}, el(Spinner, null), el('span', null, t(isAr, 'Loading preview…', 'جارٍ تحميل المعاينة…')));
	}

	function PreviewEmpty() {
		var state = useSharedPreviewLang();
		var isAr = state[0] === 'ar';
		return el('div', {
			className: 'tp-block-preview__empty',
			style: {
				padding: '20px 16px',
				textAlign: 'center',
				border: '1px dashed #c3c4c7',
				borderRadius: '6px',
				color: '#50575e',
				background: '#f6f7f7'
			}
		}, t(isAr, 'No preview output returned.', 'لا توجد معاينة متاحة.'));
	}

	function PreviewError(errProps) {
		var state = useSharedPreviewLang();
		var isAr = state[0] === 'ar';
		var msg =
			errProps && errProps.response && errProps.response.errorMsg
				? errProps.response.errorMsg
				: t(isAr, 'Unable to load block preview.', 'تعذر تحميل معاينة المكوّن.');
		return el(Notice, { status: 'error', isDismissible: false }, msg);
	}

	function BlockPreview(props) {
		var blockName = props.blockName;
		var attributes = props.attributes;
		var previewLang = props.previewLang;
		var isAr = previewLang === 'ar';
		var previewRef = useRef(null);

		var urlQueryArgs = useMemo(function () {
			return { tp_lang: previewLang };
		}, [previewLang]);

		useEffect(function () {
			var container = previewRef.current;
			if (!container) {
				return;
			}
			container.inert = true;
		}, []);

		function handleClickCapture(event) {
			var target = event && event.target;
			if (target && typeof target.closest === 'function' && target.closest('a, button, input, select, textarea, label, form, summary, [role="button"]')) {
				// Prevent link navigation or form action while letting clicks bubble to blockProps for selection.
				event.preventDefault();
			}
		}

		function handleSubmitCapture(event) {
			event.preventDefault();
			event.stopPropagation();
		}

		if (!ServerSideRender) {
			return el('div', {
				className: 'tp-block-preview tp-block-preview--missing-ssr',
				dir: isAr ? 'rtl' : 'ltr'
			}, el(Notice, { status: 'warning', isDismissible: false }, t(isAr, 'ServerSideRender is not loaded.', 'مكوّن ServerSideRender غير محمّل.')));
		}

		return el('div', {
			ref: previewRef,
			className: 'tp-block-preview',
			dir: isAr ? 'rtl' : 'ltr',
			'data-tp-lang': previewLang,
			onClickCapture: handleClickCapture,
			onAuxClickCapture: handleClickCapture,
			onSubmitCapture: handleSubmitCapture
		}, el(ServerSideRender, {
			block: blockName,
			attributes: attributes,
			urlQueryArgs: urlQueryArgs,
			httpMethod: 'POST',
			LoadingResponsePlaceholder: PreviewLoading,
			EmptyResponsePlaceholder: PreviewEmpty,
			ErrorResponsePlaceholder: PreviewError
		}));
	}

	function ImageControl(props) {
		var imageId = parseInt(props.value, 10) || 0;
		var onChange = props.onChange;
		var isAr = props.isAr;
		var label = props.label || t(isAr, 'Image', 'الصورة');

		var localMediaState = useState(null);
		var cachedMedia = localMediaState[0];
		var setCachedMedia = localMediaState[1];

		var storeMedia = useAttachment(imageId);

		useEffect(function () {
			if (!imageId || (cachedMedia && parseInt(cachedMedia.id, 10) !== imageId)) {
				setCachedMedia(null);
			}
		}, [imageId]);

		var activeMedia = storeMedia || cachedMedia;
		var previewUrl = imageId ? getMediaPreviewUrl(activeMedia) : '';
		var previewAlt = getMediaAlt(activeMedia);

		function renderMediaButton(openObj) {
			return el('div', {
				className: 'tp-media-control__actions',
				style: { display: 'flex', flexWrap: 'wrap', gap: '8px', alignItems: 'center' }
			},
			el(Button, {
				variant: imageId ? 'secondary' : 'primary',
				size: 'compact',
				onClick: openObj.open
			}, imageId ? t(isAr, 'Replace Image', 'تغيير الصورة') : t(isAr, 'Select Image', 'اختيار صورة')),
			imageId > 0
				? el(Button, {
					variant: 'tertiary',
					isDestructive: true,
					size: 'compact',
					onClick: function () {
						setCachedMedia(null);
						onChange(0);
					}
				}, t(isAr, 'Remove', 'إزالة'))
				: null);
		}

		var uploadControl = MediaUpload
			? el(MediaUpload, {
				onSelect: function (media) {
					var nextId = media && media.id ? parseInt(media.id, 10) : 0;
					setCachedMedia(media || null);
					onChange(isNaN(nextId) ? 0 : nextId);
				},
				allowedTypes: ['image'],
				value: imageId || undefined,
				render: renderMediaButton
			})
			: el('p', { className: 'tp-media-control__fallback' }, t(isAr, 'Media upload component is unavailable.', 'أداة رفع الوسائط غير متاحة.'));

		var guardedUpload = MediaUploadCheck
			? el(MediaUploadCheck, {
				fallback: el('p', { className: 'tp-media-control__fallback' }, t(isAr, 'Media upload permission required.', 'يلزم إذن رفع الوسائط.'))
			}, uploadControl)
			: uploadControl;

		return el(BaseControl, {
			label: label,
			className: 'tp-media-control'
		},
		imageId > 0
			? el('div', {
				className: 'tp-media-control__preview',
				style: { marginBottom: '8px' }
			},
			previewUrl
				? el('img', {
					src: previewUrl,
					alt: previewAlt,
					style: {
						display: 'block',
						width: '100%',
						maxHeight: '140px',
						objectFit: 'cover',
						borderRadius: '4px',
						border: '1px solid #dcdcde',
						marginBottom: '4px'
					}
				})
				: null,
			el('div', {
				style: { fontSize: '12px', color: '#50575e' }
			}, '#' + imageId + (previewAlt ? ' — ' + previewAlt : '')))
			: null,
		guardedUpload);
	}

	function CopyPanel(props) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var isAr = props.isAr;

		return el(PanelBody, {
			title: t(isAr, 'Content', 'المحتوى'),
			initialOpen: true
		},
		el(TextControl, {
			label: t(isAr, 'Title (EN)', 'العنوان (EN)'),
			value: attributes.title || '',
			placeholder: t(isAr, 'Leave empty for default', 'اتركه فارغاً للافتراضي'),
			dir: 'ltr',
			onChange: function (val) {
				setAttributes({ title: val });
			}
		}),
		el(TextControl, {
			label: t(isAr, 'Title (AR)', 'العنوان (AR)'),
			value: attributes.titleAr || '',
			placeholder: t(isAr, 'اتركه فارغاً للافتراضي', 'اتركه فارغاً للافتراضي'),
			dir: 'rtl',
			onChange: function (val) {
				setAttributes({ titleAr: val });
			}
		}),
		el(TextareaControl, {
			label: t(isAr, 'Body (EN)', 'النص (EN)'),
			value: attributes.body || '',
			placeholder: t(isAr, 'Leave empty for default', 'اتركه فارغاً للافتراضي'),
			dir: 'ltr',
			rows: 3,
			onChange: function (val) {
				setAttributes({ body: val });
			}
		}),
		el(TextareaControl, {
			label: t(isAr, 'Body (AR)', 'النص (AR)'),
			value: attributes.bodyAr || '',
			placeholder: t(isAr, 'اتركه فارغاً للافتراضي', 'اتركه فارغاً للافتراضي'),
			dir: 'rtl',
			rows: 3,
			onChange: function (val) {
				setAttributes({ bodyAr: val });
			}
		}));
	}

	function ActionLinkPanel(props) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var isAr = props.isAr;

		return el(PanelBody, {
			title: t(isAr, 'Action Link', 'زر ورابط الإجراء'),
			initialOpen: true
		},
		el(TextControl, {
			label: t(isAr, 'Label (EN)', 'نص الزر (EN)'),
			value: attributes.label || '',
			placeholder: t(isAr, 'Leave empty for default', 'اتركه فارغاً للافتراضي'),
			dir: 'ltr',
			onChange: function (val) {
				setAttributes({ label: val });
			}
		}),
		el(TextControl, {
			label: t(isAr, 'Label (AR)', 'نص الزر (AR)'),
			value: attributes.labelAr || '',
			placeholder: t(isAr, 'اتركه فارغاً للافتراضي', 'اتركه فارغاً للافتراضي'),
			dir: 'rtl',
			onChange: function (val) {
				setAttributes({ labelAr: val });
			}
		}),
		el(TextControl, {
			label: t(isAr, 'URL (EN)', 'الرابط (EN)'),
			value: attributes.url || '',
			placeholder: 'https://... or /path',
			dir: 'ltr',
			onChange: function (val) {
				setAttributes({ url: val });
			}
		}),
		el(TextControl, {
			label: t(isAr, 'URL (AR)', 'الرابط (AR)'),
			value: attributes.urlAr || '',
			placeholder: 'https://... or /path',
			dir: 'ltr',
			onChange: function (val) {
				setAttributes({ urlAr: val });
			}
		}));
	}

	function ItemsPanel(props) {
		var items = Array.isArray(props.items) ? props.items : [];
		var onChange = props.onChange;
		var withMediaAndLinks = Boolean(props.withMediaAndLinks);
		var isAr = props.isAr;

		function updateItem(index, patch) {
			var next = items.map(function (entry, i) {
				if (i !== index) {
					return entry;
				}
				return Object.assign({}, entry && typeof entry === 'object' ? entry : {}, patch);
			});
			onChange(next);
		}

		function addItem() {
			var emptyItem = withMediaAndLinks
				? { title: '', titleAr: '', body: '', bodyAr: '', url: '', urlAr: '', image: 0 }
				: { title: '', titleAr: '', body: '', bodyAr: '' };
			onChange(items.concat([emptyItem]));
		}

		function removeItem(index) {
			onChange(items.filter(function (_, i) {
				return i !== index;
			}));
		}

		function moveItem(index, delta) {
			var target = index + delta;
			if (target < 0 || target >= items.length) {
				return;
			}
			var next = items.slice();
			var current = next[index];
			next[index] = next[target];
			next[target] = current;
			onChange(next);
		}

		return el(PanelBody, {
			title: t(isAr, 'Items', 'العناصر') + (items.length ? ' (' + items.length + ')' : ''),
			initialOpen: true
		},
		items.length === 0
			? el('p', {
				className: 'tp-items-empty-hint',
				style: { color: '#50575e', fontSize: '12px', marginTop: 0 }
			}, t(isAr, 'Leave empty to use default items, or add custom items below.', 'اتركها فارغة لاستخدام العناصر الافتراضية، أو أضف عناصر مخصصة أدناه.'))
			: null,
		items.map(function (rawItem, idx) {
			var item = rawItem && typeof rawItem === 'object' ? rawItem : {};
			var previewTitle = isAr ? (item.titleAr || item.title || '') : (item.title || item.titleAr || '');
			var headerLabel = '#' + (idx + 1) + (previewTitle ? ' — ' + previewTitle : '');

			return el('div', {
				key: 'tp-item-' + idx,
				className: 'tp-repeater-item',
				style: {
					padding: '10px',
					marginBottom: '10px',
					border: '1px solid #dcdcde',
					borderRadius: '4px',
					background: '#fff'
				}
			},
			el('div', {
				className: 'tp-repeater-item__header',
				style: {
					display: 'flex',
					alignItems: 'center',
					justifyContent: 'space-between',
					gap: '6px',
					marginBottom: '8px',
					paddingBottom: '6px',
					borderBottom: '1px solid #f0f0f1'
				}
			},
			el('strong', {
				style: {
					fontSize: '12px',
					overflow: 'hidden',
					textOverflow: 'ellipsis',
					whiteSpace: 'nowrap'
				}
			}, headerLabel),
			el('div', {
				style: { display: 'flex', gap: '4px', flexShrink: 0 }
			},
			el(Button, {
				variant: 'tertiary',
				size: 'compact',
				disabled: idx === 0,
				label: t(isAr, 'Move up', 'تحريك لأعلى'),
				onClick: function () {
					moveItem(idx, -1);
				}
			}, '↑'),
			el(Button, {
				variant: 'tertiary',
				size: 'compact',
				disabled: idx === items.length - 1,
				label: t(isAr, 'Move down', 'تحريك لأسفل'),
				onClick: function () {
					moveItem(idx, 1);
				}
			}, '↓'),
			el(Button, {
				variant: 'tertiary',
				isDestructive: true,
				size: 'compact',
				label: t(isAr, 'Remove item', 'حذف العنصر'),
				onClick: function () {
					removeItem(idx);
				}
			}, t(isAr, 'Remove', 'حذف')))),
			el(TextControl, {
				label: t(isAr, 'Title (EN)', 'العنوان (EN)'),
				value: item.title || '',
				dir: 'ltr',
				onChange: function (val) {
					updateItem(idx, { title: val });
				}
			}),
			el(TextControl, {
				label: t(isAr, 'Title (AR)', 'العنوان (AR)'),
				value: item.titleAr || '',
				dir: 'rtl',
				onChange: function (val) {
					updateItem(idx, { titleAr: val });
				}
			}),
			el(TextareaControl, {
				label: t(isAr, 'Body (EN)', 'النص (EN)'),
				value: item.body || '',
				dir: 'ltr',
				rows: 2,
				onChange: function (val) {
					updateItem(idx, { body: val });
				}
			}),
			el(TextareaControl, {
				label: t(isAr, 'Body (AR)', 'النص (AR)'),
				value: item.bodyAr || '',
				dir: 'rtl',
				rows: 2,
				onChange: function (val) {
					updateItem(idx, { bodyAr: val });
				}
			}),
			withMediaAndLinks
				? el(Fragment, null,
					el(ImageControl, {
						label: t(isAr, 'Card Image', 'صورة البطاقة'),
						value: item.image || 0,
						isAr: isAr,
						onChange: function (nextImageId) {
							updateItem(idx, { image: nextImageId });
						}
					}),
					el(TextControl, {
						label: t(isAr, 'URL (EN)', 'الرابط (EN)'),
						value: item.url || '',
						placeholder: 'https://... or /path',
						dir: 'ltr',
						onChange: function (val) {
							updateItem(idx, { url: val });
						}
					}),
					el(TextControl, {
						label: t(isAr, 'URL (AR)', 'الرابط (AR)'),
						value: item.urlAr || '',
						placeholder: 'https://... or /path',
						dir: 'ltr',
						onChange: function (val) {
							updateItem(idx, { urlAr: val });
						}
					}))
				: null);
		}),
		el(Button, {
			variant: 'secondary',
			onClick: addItem
		}, t(isAr, '+ Add Item', '+ إضافة عنصر')));
	}

	function RecordsSelectionPanel(props) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var recordsList = props.recordsList;
		var recordsKey = props.recordsKey;
		var isAr = props.isAr;

		var selectedIds = Array.isArray(attributes.ids)
			? attributes.ids
				.map(function (v) {
					return parseInt(v, 10);
				})
				.filter(function (v) {
					return !isNaN(v) && v > 0;
				})
			: [];

		function toggleId(id, checked) {
			var filtered = selectedIds.filter(function (existing) {
				return existing !== id;
			});
			if (checked) {
				filtered.push(id);
			}
			setAttributes({ ids: filtered });
		}

		var panelTitle = recordsKey === 'books' ? t(isAr, 'Books', 'الكتب') :
			recordsKey === 'teachers'
				? t(isAr, 'Teachers Selection', 'اختيار المعلمين')
				: t(isAr, 'Programs Selection', 'اختيار البرامج');

		return el(PanelBody, {
			title: panelTitle,
			initialOpen: true
		},
		el(BaseControl, {
			label: recordsKey === 'books' ? panelTitle : recordsKey === 'teachers' ? t(isAr, 'Teachers', 'المعلمون') : t(isAr, 'Programs', 'البرامج'),
			help: t(isAr, 'Leave all unchecked to display default/all records.', 'اترك الجميع غير محدد لعرض الكل افتراضياً.')
		},
		recordsList.length === 0
			? el('p', { style: { color: '#50575e', fontSize: '12px', margin: '4px 0' } }, t(isAr, 'No records available.', 'لا توجد عناصر متاحة.'))
			: el('div', {
				className: 'tp-records-checkboxes',
				style: {
					maxHeight: '180px',
					overflowY: 'auto',
					padding: '6px 8px',
					border: '1px solid #dcdcde',
					borderRadius: '4px',
					background: '#fff'
				}
			},
			recordsList.map(function (rec) {
				var recId = parseInt(rec && rec.id, 10);
				if (isNaN(recId) || recId <= 0) {
					return null;
				}
				var isChecked = selectedIds.indexOf(recId) !== -1;
				return el(CheckboxControl, {
					key: 'tp-rec-' + recId,
					label: rec.title || '#' + recId,
					checked: isChecked,
					onChange: function (checked) {
						toggleId(recId, Boolean(checked));
					}
				});
			}))),
		el(SelectControl, {
			label: t(isAr, 'Order', 'الترتيب'),
			value: attributes.order || 'menu',
			options: [
				{ label: t(isAr, 'Menu Order', 'ترتيب القائمة'), value: 'menu' },
				{ label: t(isAr, 'Title', 'العنوان'), value: 'title' },
				{ label: t(isAr, 'Selected Order', 'ترتيب الاختيار'), value: 'selected' }
			],
			onChange: function (val) {
				setAttributes({ order: val });
			}
		}),
		el(ToggleControl, {
			label: t(isAr, 'Compact layout', 'عرض مضغوط'),
			checked: Boolean(attributes.compact),
			onChange: function (val) {
				setAttributes({ compact: Boolean(val) });
			}
		}));
	}

	function ProgramSelectPanel(props) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var isAr = props.isAr;

		var options = [
			{ label: t(isAr, '— Default / None —', '— افتراضي / بدون تحديد —'), value: '0' }
		];
		programRecords.forEach(function (rec) {
			var recId = parseInt(rec && rec.id, 10);
			if (!isNaN(recId) && recId > 0) {
				options.push({
					label: rec.title || '#' + recId,
					value: String(recId)
				});
			}
		});

		var currentProgram = parseInt(attributes.program, 10);
		var valueStr = !isNaN(currentProgram) && currentProgram > 0 ? String(currentProgram) : '0';

		return el(PanelBody, {
			title: t(isAr, 'Trial Program', 'برنامج الحصة التجريبية'),
			initialOpen: true
		},
		el(SelectControl, {
			label: t(isAr, 'Program', 'البرنامج'),
			value: valueStr,
			options: options,
			onChange: function (val) {
				var parsed = parseInt(val, 10);
				setAttributes({ program: isNaN(parsed) ? 0 : parsed });
			}
		}));
	}

	function StyleMotionPanel(props) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var isAr = props.isAr;

		return el(PanelBody, {
			title: t(isAr, 'Tone & Motion', 'اللون والحركة'),
			initialOpen: true
		},
		el(SelectControl, {
			label: t(isAr, 'Tone', 'النغمة اللونية'),
			value: attributes.tone || (['hero','cinema','statistics','booking'].includes(props.slug) ? 'emerald' : 'cream'),
			options: [
				{ label: t(isAr, 'Emerald', 'زمردي (Emerald)'), value: 'emerald' },
				{ label: t(isAr, 'Cream', 'كريمي (Cream)'), value: 'cream' },
				{ label: t(isAr, 'Gold', 'ذهبي (Gold)'), value: 'gold' }
			],
			onChange: function (val) {
				setAttributes({ tone: val });
			}
		}),
		el(SelectControl, {
			label: t(isAr, 'Motion', 'الحركة'),
			value: attributes.motion || 'default',
			options: [
				{ label: t(isAr, 'Default', 'افتراضي'), value: 'default' },
				{ label: t(isAr, 'Reduced', 'مخفف'), value: 'reduced' },
				{ label: t(isAr, 'Off', 'معطل'), value: 'off' }
			],
			onChange: function (val) {
				setAttributes({ motion: val });
			}
		}));
	}

	function PreviewLanguagePanel(props) {
		var previewLang = props.previewLang;
		var setPreviewLang = props.setPreviewLang;
		var meta = props.meta;
		var slug = props.slug;
		var isAr = previewLang === 'ar';

		var blockHeading = isAr ? (meta.ar || meta.en || slug) : (meta.en || meta.ar || slug);
		var subHeading = isAr ? (meta.en || '') : (meta.ar || '');

		return el(PanelBody, {
			title: t(isAr, 'Preview Language', 'لغة المعاينة'),
			initialOpen: true
		},
		el('div', {
			style: { marginBottom: '10px', fontSize: '12px', color: '#50575e' }
		},
		el('strong', { style: { color: '#1e1e1e' } }, blockHeading),
		subHeading && subHeading !== blockHeading ? el('span', null, ' · ' + subHeading) : null),
		el(ButtonGroup, {
			className: 'tp-lang-toggle',
			style: { display: 'flex', width: '100%' }
		},
		el(Button, {
			variant: previewLang === 'en' ? 'primary' : 'secondary',
			'aria-pressed': previewLang === 'en',
			style: { flex: 1, justifyContent: 'center' },
			onClick: function () {
				setPreviewLang('en');
			}
		}, 'English (EN)'),
		el(Button, {
			variant: previewLang === 'ar' ? 'primary' : 'secondary',
			'aria-pressed': previewLang === 'ar',
			style: { flex: 1, justifyContent: 'center' },
			onClick: function () {
				setPreviewLang('ar');
			}
		}, 'العربية (AR)')),
		el('p', {
			style: { marginTop: '8px', marginBottom: 0, fontSize: '11px', color: '#757575' }
		}, t(isAr, 'Shared across all Tahfeez Path blocks and synced with the Arabic Page toggle.', 'مشتركة لجميع مكوّنات مسار التحفيظ وتُحدَّث مع خيار الصفحة العربية.')));
	}

	function createBlockEdit(slug, meta, features) {
		var blockName = 'tp/' + slug;

		return function BlockEdit(props) {
			var attributes = props.attributes || {};
			var setAttributes = props.setAttributes;

			var langState = useSharedPreviewLang();
			var previewLang = langState[0];
			var setPreviewLang = langState[1];
			var isAr = previewLang === 'ar';

			var blockProps = useBlockProps({
				className: 'tp-editor-block tp-editor-block--' + slug
			});

			var toolbarControls =
				BlockControls && ToolbarGroup && ToolbarButton
					? el(BlockControls, null,
						el(ToolbarGroup, { label: t(isAr, 'Preview Language', 'لغة المعاينة') },
							el(ToolbarButton, {
								isPressed: previewLang === 'en',
								onClick: function () {
									setPreviewLang('en');
								}
							}, 'EN'),
							el(ToolbarButton, {
								isPressed: previewLang === 'ar',
								onClick: function () {
									setPreviewLang('ar');
								}
							}, 'AR')))
					: null;

			var recordsList = features.recordsKey === 'books' ? records.books :
				features.recordsKey === 'teachers'
					? teacherRecords
					: features.recordsKey === 'programs'
						? programRecords
						: [];

			return el(Fragment, null,
				toolbarControls,
				el(InspectorControls, null,
					el(PreviewLanguagePanel, {
						previewLang: previewLang,
						setPreviewLang: setPreviewLang,
						meta: meta,
						slug: slug
					}),
					features.copy
						? el(CopyPanel, {
							attributes: attributes,
							setAttributes: setAttributes,
							isAr: isAr
						})
						: null,
					features.cta
						? el(ActionLinkPanel, {
							attributes: attributes,
							setAttributes: setAttributes,
							isAr: isAr
						})
						: null,
					features.image
						? el(PanelBody, {
							title: t(isAr, 'Image', 'الصورة'),
							initialOpen: true
						},
						el(ImageControl, {
							label: t(isAr, 'Featured Image', 'الصورة الرئيسية'),
							value: attributes.image || 0,
							isAr: isAr,
							onChange: function (nextId) {
								setAttributes({ image: nextId });
							}
						}))
						: null,
					features.items
						? el(ItemsPanel, {
							items: attributes.items,
							withMediaAndLinks: features.itemMediaLinks,
							isAr: isAr,
							onChange: function (nextItems) {
								setAttributes({ items: nextItems });
							}
						})
						: null,
					slug === 'collection' && el(PanelBody, { title: t(isAr,'Filters','التصفية') },
						['category','level'].map(function (key) {
							var terms = key === 'category' ? lib.categories : lib.levels;
							return el(SelectControl, {
								key: key, label: key === 'category' ? t(isAr,'Category','الفئة') : t(isAr,'Level','المستوى'),
								value: String(attributes[key] || 0),
								options: [{ value: '0', label: t(isAr,'All','الكل') }].concat(
									Object.keys(terms).map(id => ({ value: id, label: terms[id] }))),
								onChange: value => setAttributes({ [key]: Number(value) })
							});
						})),
					features.recordsKey
						? el(RecordsSelectionPanel, {
							attributes: attributes,
							setAttributes: setAttributes,
							recordsList: recordsList,
							recordsKey: features.recordsKey,
							isAr: isAr
						})
						: null,
					features.programSelect
						? el(ProgramSelectPanel, {
							attributes: attributes,
							setAttributes: setAttributes,
							isAr: isAr
						})
						: null,
					el(StyleMotionPanel, {
						slug: slug,
						attributes: attributes,
						setAttributes: setAttributes,
						isAr: isAr
					})),
				el('div', blockProps,
					el(BlockPreview, {
						blockName: blockName,
						attributes: attributes,
						previewLang: previewLang
					})));
		};
	}

	function registerAllBlocks() {
		var slugs = Object.keys(blockMetaMap);
		var defaultArabic = toBool(lib.arabic);

		slugs.forEach(function (slug) {
			var blockName = 'tp/' + slug;
			if (typeof getBlockType === 'function' && getBlockType(blockName)) {
				return;
			}

			var meta = blockMetaMap[slug] && typeof blockMetaMap[slug] === 'object' ? blockMetaMap[slug] : {};
			var features = BLOCK_FEATURES[slug] || {
				copy: true,
				image: false,
				cta: false,
				items: false,
				itemMediaLinks: false,
				recordsKey: null,
				programSelect: false
			};

			var primaryTitle = defaultArabic
				? meta.ar || meta.en || slug
				: meta.en || meta.ar || slug;
			var secondaryTitle = defaultArabic ? meta.en || '' : meta.ar || '';
			var keywords = ['tahfeez', 'tp', slug, meta.en || '', meta.ar || ''].filter(function (item, idx, arr) {
				return Boolean(item) && arr.indexOf(item) === idx;
			});

			registerBlockType(blockName, {
				apiVersion: 3,
				title: primaryTitle,
				description: secondaryTitle && secondaryTitle !== primaryTitle ? secondaryTitle : '',
				category: 'tahfeez-path',
				icon: meta.icon || 'block-default',
				keywords: keywords,
				example: {},
				edit: createBlockEdit(slug, meta, features),
				save: function () {
					return null;
				}
			});
		});
	}

	registerAllBlocks();
})(window.wp);
