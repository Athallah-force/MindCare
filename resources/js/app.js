import "./bootstrap";
import Cropper from "cropperjs";

// Make Cropper available globally
window.Cropper = Cropper;

// Import flatpickr and its CSS
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";

// Import Indonesian locale
import { Indonesian } from "flatpickr/dist/l10n/id";

// Make flatpickr available globally
window.flatpickr = flatpickr;
window.flatpickr.localize(Indonesian);

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();
