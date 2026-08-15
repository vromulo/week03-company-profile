import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import { library, dom } from '@fortawesome/fontawesome-svg-core';
import { faFacebookF, faInstagram, faTiktok } from '@fortawesome/free-brands-svg-icons';

// Register Font Awesome icons
library.add(faFacebookF, faInstagram, faTiktok);
dom.watch();

// Initialize Lucide icons
createIcons({ icons });

// Initialize Alpine
window.Alpine = Alpine;
Alpine.start();