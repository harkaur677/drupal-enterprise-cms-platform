<?php

namespace Drupal\public_notice_api\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Mock API controller for public notices.
 */
class PublicNoticeController extends ControllerBase {
  public function list(): JsonResponse {
    $items = [
      [
        'id' => 1001,
        'title' => 'Treasury Portal Maintenance Window',
        'category' => 'System Notice',
        'status' => 'published',
        'publishedDate' => '2026-04-01',
      ],
      [
        'id' => 1002,
        'title' => 'Updated Public Service Form Instructions',
        'category' => 'Citizen Services',
        'status' => 'published',
        'publishedDate' => '2026-04-10',
      ],
    ];

    return new JsonResponse([
      'source' => 'Drupal Enterprise CMS Mock API',
      'count' => count($items),
      'items' => $items,
    ]);
  }
}
