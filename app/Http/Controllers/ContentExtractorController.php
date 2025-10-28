<?php

namespace App\Http\Controllers;

use App\Services\ContentExtractorService;
use App\Models\ExtractedContent;
use Illuminate\Http\Request;

class ContentExtractorController extends Controller
{
  protected $extractorService;

  public function __construct(ContentExtractorService $extractorService)
  {
    $this->extractorService = $extractorService;
  }

  // Form trích xuất
  public function index()
  {
    $extractedList = ExtractedContent::latest()->paginate(10);
    return view('content-extractor.index', compact('extractedList'));
  }

  // Trích xuất nội dung
  public function extract(Request $request)
  {
    $request->validate(['url' => 'required|url']);

    $url = $request->input('url');

    // Kiểm tra đã trích xuất chưa
    $existing = ExtractedContent::where('url', $url)->first();
    if ($existing) {
      return redirect()->route('extractor.show', $existing->id);
    }

    $result = $this->extractorService->extractContent($url);

    if ($result['success']) {
      $extracted = ExtractedContent::create([
        'url' => $url,
        'title' => $result['title'],
        'content' => $result['content'],
        'images' => $result['images'],
        'source_domain' => $result['domain']
      ]);

      return redirect()->route('extractor.show', $extracted->id);
    }

    return back()->with('error', $result['error']);
  }

  // Hiển thị nội dung trích xuất
  public function show($id)
  {
    $content = ExtractedContent::find($id);
    return view('content-extractor.show', compact('content'));
  }
}
