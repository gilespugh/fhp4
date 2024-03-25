import './bootstrap';

import jQuery from 'jquery';
window.$ = jQuery;

import.meta.glob([
    // Imports all the files in /resources/images/
    '../images/**',
  ]);

import './additional_address.js';
import './additional_occupation.js';
import './additional_document.js';
import './additional_image.js';
  