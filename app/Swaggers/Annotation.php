<?php

namespace App\Swaggers;

use OpenApi\Spec as OA;

#[OA\Info(title: 'Megaspeed API', version: '1.0.0')]
#[OA\Security\Scheme\Http(component: 'sanctum', scheme: 'bearer', bearerFormat: 'Sanctum')]
class Annotation {}
