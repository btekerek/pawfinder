import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const OUTPUT_WIDTH = 1200;
const OUTPUT_HEIGHT = 900;

function initPetImageEditors() {
	document.querySelectorAll('[data-pet-image-editor]').forEach((editor) => {
		const fileInput = editor.querySelector('[data-image-editor-input]');
		const panel = editor.querySelector('[data-image-editor-panel]');
		const frame = editor.querySelector('[data-image-editor-frame]');
		const preview = editor.querySelector('[data-image-editor-preview]');
		const zoomInput = editor.querySelector('[data-image-editor-zoom]');
		const zoomValue = editor.querySelector('[data-image-editor-zoom-value]');
		const resetButton = editor.querySelector('[data-image-editor-reset]');
		const status = editor.querySelector('[data-image-editor-status]');
		const form = editor.closest('form');

		if (!fileInput || !panel || !frame || !preview || !zoomInput || !zoomValue || !resetButton || !status || !form) {
			return;
		}

		let objectUrl = null;
		let image = null;
		let baseScale = 1;
		let zoom = 1;
		let offsetX = 0;
		let offsetY = 0;
		let isDragging = false;
		let dragPointerId = null;
		let dragStartX = 0;
		let dragStartY = 0;
		let isSubmittingAdjustedImage = false;

		const frameSize = () => {
			const rect = frame.getBoundingClientRect();

			return {
				width: rect.width || 320,
				height: rect.height || 240,
			};
		};

		const setStatus = (message) => {
			status.textContent = message;
		};

		const updateZoomLabel = () => {
			zoomValue.textContent = `${Math.round(zoom * 100)}%`;
		};

		const clampOffsets = () => {
			if (!image) {
				return;
			}

			const { width, height } = frameSize();
			const renderedWidth = image.naturalWidth * baseScale * zoom;
			const renderedHeight = image.naturalHeight * baseScale * zoom;
			const minX = Math.min(0, width - renderedWidth);
			const minY = Math.min(0, height - renderedHeight);

			offsetX = renderedWidth <= width ? (width - renderedWidth) / 2 : Math.min(0, Math.max(minX, offsetX));
			offsetY = renderedHeight <= height ? (height - renderedHeight) / 2 : Math.min(0, Math.max(minY, offsetY));
		};

		const renderPreview = () => {
			if (!image) {
				return;
			}

			preview.style.width = `${image.naturalWidth}px`;
			preview.style.height = `${image.naturalHeight}px`;
			preview.style.transformOrigin = 'top left';
			preview.style.transform = `translate(${offsetX}px, ${offsetY}px) scale(${baseScale * zoom})`;
		};

		const resetPosition = () => {
			if (!image) {
				return;
			}

			const { width, height } = frameSize();

			baseScale = Math.max(width / image.naturalWidth, height / image.naturalHeight);
			zoom = Number(zoomInput.value) / 100;
			offsetX = (width - image.naturalWidth * baseScale * zoom) / 2;
			offsetY = (height - image.naturalHeight * baseScale * zoom) / 2;

			clampOffsets();
			updateZoomLabel();
			renderPreview();
		};

		const clearObjectUrl = () => {
			if (!objectUrl) {
				return;
			}

			URL.revokeObjectURL(objectUrl);
			objectUrl = null;
		};

		const clearEditor = () => {
			image = null;
			preview.removeAttribute('src');
			preview.style.transform = '';
			preview.style.width = '';
			preview.style.height = '';
			panel.classList.add('hidden');
			zoomInput.value = '100';
			zoom = 1;
			updateZoomLabel();
			setStatus('Choose a photo to adjust how it fits the listing frame.');
			delete form.dataset.imageEditorReady;
		};

		const loadImage = (file) => {
			clearObjectUrl();
			objectUrl = URL.createObjectURL(file);

			const nextImage = new Image();

			nextImage.onload = () => {
				image = nextImage;
				preview.src = objectUrl;
				panel.classList.remove('hidden');
				form.dataset.imageEditorReady = 'true';
				zoomInput.value = '100';
				resetPosition();
				setStatus('Drag to reposition your photo, then submit when it looks right.');
			};

			nextImage.onerror = () => {
				clearEditor();
				setStatus('This image could not be loaded. Please choose a different file.');
				clearObjectUrl();
			};

			nextImage.src = objectUrl;
		};

		const buildAdjustedFile = async (file) => {
			if (!image) {
				return file;
			}

			const canvas = document.createElement('canvas');
			const context = canvas.getContext('2d');

			if (!context) {
				throw new Error('Canvas is not available.');
			}

			const { width, height } = frameSize();
			const totalScale = baseScale * zoom;
			const sourceX = Math.max(0, -offsetX / totalScale);
			const sourceY = Math.max(0, -offsetY / totalScale);
			const sourceWidth = Math.min(image.naturalWidth, width / totalScale);
			const sourceHeight = Math.min(image.naturalHeight, height / totalScale);

			canvas.width = OUTPUT_WIDTH;
			canvas.height = OUTPUT_HEIGHT;
			context.imageSmoothingEnabled = true;
			context.imageSmoothingQuality = 'high';
			context.drawImage(image, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, OUTPUT_WIDTH, OUTPUT_HEIGHT);

			const blob = await new Promise((resolve, reject) => {
				canvas.toBlob(
					(result) => {
						if (result) {
							resolve(result);
							return;
						}

						reject(new Error('Failed to export the edited image.'));
					},
					'image/jpeg',
					0.9,
				);
			});

			const nameWithoutExtension = file.name.replace(/\.[^.]+$/, '');

			return new File([blob], `${nameWithoutExtension || 'pet-photo'}.jpg`, {
				type: 'image/jpeg',
				lastModified: Date.now(),
			});
		};

		fileInput.addEventListener('change', () => {
			delete form.dataset.imageEditorProcessed;

			const [file] = fileInput.files || [];

			if (!file) {
				clearEditor();
				return;
			}

			loadImage(file);
		});

		zoomInput.addEventListener('input', () => {
			if (!image) {
				return;
			}

			zoom = Number(zoomInput.value) / 100;
			clampOffsets();
			updateZoomLabel();
			renderPreview();
		});

		resetButton.addEventListener('click', () => {
			if (!image) {
				return;
			}

			zoomInput.value = '100';
			resetPosition();
		});

		frame.addEventListener('pointerdown', (event) => {
			if (!image) {
				return;
			}

			isDragging = true;
			dragPointerId = event.pointerId;
			dragStartX = event.clientX - offsetX;
			dragStartY = event.clientY - offsetY;
			frame.classList.remove('cursor-grab');
			frame.classList.add('cursor-grabbing');
			frame.setPointerCapture(event.pointerId);
		});

		frame.addEventListener('pointermove', (event) => {
			if (!isDragging || dragPointerId !== event.pointerId) {
				return;
			}

			offsetX = event.clientX - dragStartX;
			offsetY = event.clientY - dragStartY;
			clampOffsets();
			renderPreview();
		});

		const stopDragging = (event) => {
			if (!isDragging || dragPointerId !== event.pointerId) {
				return;
			}

			isDragging = false;
			dragPointerId = null;
			frame.classList.remove('cursor-grabbing');
			frame.classList.add('cursor-grab');

			if (frame.hasPointerCapture(event.pointerId)) {
				frame.releasePointerCapture(event.pointerId);
			}
		};

		frame.addEventListener('pointerup', stopDragging);
		frame.addEventListener('pointercancel', stopDragging);
		frame.addEventListener('lostpointercapture', () => {
			isDragging = false;
			dragPointerId = null;
			frame.classList.remove('cursor-grabbing');
			frame.classList.add('cursor-grab');
		});

		window.addEventListener('resize', () => {
			if (!image) {
				return;
			}

			resetPosition();
		});

		form.addEventListener('submit', async (event) => {
			if (form.dataset.imageEditorProcessed === 'true' || form.dataset.imageEditorReady !== 'true') {
				return;
			}

			const [file] = fileInput.files || [];

			if (!file || isSubmittingAdjustedImage) {
				return;
			}

			event.preventDefault();
			isSubmittingAdjustedImage = true;
			setStatus('Preparing your adjusted photo...');

			try {
				const adjustedFile = await buildAdjustedFile(file);
				const dataTransfer = new DataTransfer();

				dataTransfer.items.add(adjustedFile);
				fileInput.files = dataTransfer.files;
				form.dataset.imageEditorProcessed = 'true';
				setStatus('Photo adjusted. Uploading your listing...');
			} catch (error) {
				console.error(error);
				form.dataset.imageEditorProcessed = 'true';
				setStatus('Could not prepare the adjusted image. Uploading the original file instead.');
			} finally {
				isSubmittingAdjustedImage = false;
				form.requestSubmit();
			}
		});

		updateZoomLabel();

		window.addEventListener('beforeunload', clearObjectUrl);
	});
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', initPetImageEditors, { once: true });
} else {
	initPetImageEditors();
}
