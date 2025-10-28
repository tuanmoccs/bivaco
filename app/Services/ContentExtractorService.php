<?php

namespace App\Services;

use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Http;

class ContentExtractorService
{

  // Trích xuất nội dung từ URL
  public function extractContent($url)
  {
    try {
      $response = Http::timeout(30)->get($url);
      $html = $response->body();

      $crawler = new Crawler($html);

      // Trích xuất tiêu đề
      $title = optional($crawler->filter('h1, title')->first())->text() ?? 'Untitled';


      // Loại bỏ các phần tử không cần thiết
      $this->removeUnwantedElements($crawler);

      // Trích xuất nội dung chính
      $content = $this->extractMainContent($crawler);

      // Trích xuất hình ảnh
      $images = $this->extractImages($crawler, $url);

      // Lấy domain
      $domain = parse_url($url, PHP_URL_HOST);

      return [
        'success' => true,
        'title' => $title,
        'content' => $content,
        'images' => $images,
        'domain' => $domain
      ];
    } catch (\Exception $e) {
      return ['success' => false, 'error' => $e->getMessage()];
    }
  }

  // Loại bỏ phần tử không cần thiết
  private function removeUnwantedElements($crawler)
  {
    $selectors = [
      'nav',
      'header',
      'footer',
      '.sidebar',
      '.advertisement',
      'script',
      'style',
      '.ads',
      '.comments',
      '.related-posts',
      '.social-share',
      '.navigation',
      '[role="navigation"]'
    ];

    foreach ($selectors as $selector) {
      $crawler->filter($selector)->each(function (Crawler $node) {
        $node->getNode(0)->parentNode->removeChild($node->getNode(0));
      });
    }
  }

  // Trích xuất nội dung chính
  private function extractMainContent($crawler)
  {
    $contentSelectors = [
      'article',
      '.article-content',
      '.post-content',
      '.entry-content',
      'main',
      '.content',
      '.main-content'
    ];

    foreach ($contentSelectors as $selector) {
      $element = $crawler->filter($selector)->first();
      if ($element && $element->count() > 0) {
        return $this->cleanContent($element->html());
      }
    }

    // Nếu không tìm thấy, lấy toàn bộ body
    return $this->cleanContent($crawler->filter('body')->html());
  }

  // Làm sạch nội dung
  private function cleanContent($html)
  {
    $html = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/i', '', $html);
    $html = preg_replace('/<style\b[^<]*(?:(?!<\/style>)<[^<]*)*<\/style>/i', '', $html);
    $html = preg_replace('/<!--.*?-->/s', '', $html);

    return trim($html);
  }

  // Trích xuất hình ảnh
  private function extractImages($crawler, $baseUrl)
  {
    $images = [];
    $crawler->filter('img')->each(function (Crawler $img) use (&$images, $baseUrl) {
      $src = $img->attr('src');
      $alt = $img->attr('alt') ?? '';

      if ($src) {
        $absoluteUrl = $this->makeAbsoluteUrl($src, $baseUrl);
        $images[] = [
          'url' => $absoluteUrl,
          'alt' => $alt
        ];
      }
    });

    return $images;
  }

  // Chuyển URL tương đối thành tuyệt đối
  private function makeAbsoluteUrl($url, $baseUrl)
  {
    if (filter_var($url, FILTER_VALIDATE_URL)) {
      return $url;
    }

    $base = parse_url($baseUrl);
    $scheme = $base['scheme'] ?? 'https';
    $host = $base['host'] ?? '';

    if (strpos($url, '/') === 0) {
      return "$scheme://$host$url";
    } else {
      $path = dirname($base['path'] ?? '/');
      return "$scheme://$host$path/$url";
    }
  }
}
