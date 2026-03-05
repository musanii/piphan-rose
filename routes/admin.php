<?php

/*
|--------------------------------------------------------------------------
| Twill Admin Routes
|--------------------------------------------------------------------------
| Twill auto-registers its own routes via the TwillRouteServiceProvider.
| Add any custom admin routes here.
*/

use A17\Twill\Facades\TwillRoutes;

// Twill will auto-discover modules from config/twill.php nav
// These are here for explicitness and IDE resolution:

TwillRoutes::module('pages');
TwillRoutes::module('news');
TwillRoutes::module('events');
TwillRoutes::module('notices');
TwillRoutes::module('programmes');
TwillRoutes::module('staff-members');
TwillRoutes::module('testimonials');
TwillRoutes::module('gallery-items');
TwillRoutes::module('enquiries');
