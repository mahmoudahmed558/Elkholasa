<?php

namespace App\Jobs;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; // (1) إضافة "المسجل"

class ProcessPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $document;

    public function __construct(Document $document)
    {
        $this->document = $document;
    }

    public function handle(): void
    {
        Log::info('Job started for document: ' . $this->document->id);
        try {
            $this->document->update(['status' => 'processing']);

            $pdftotextPath = config('pdf-to-text.pdf_to_text_path');
            $pdfPath = Storage::disk('public')->path($this->document->storage_path);

            $escapedExe = escapeshellarg($pdftotextPath);
            $escapedPdf = escapeshellarg($pdfPath);

            $command = $escapedExe . ' -enc "UTF-8" ' . $escapedPdf . ' -';
            Log::info('Running command: ' . $command);

            $text = shell_exec($command);

            Log::info('Raw output from shell_exec: ' . json_encode($text));

            // (--- الخطوة الجديدة: التنظيف العميق ---)
            $cleanedText = $text;
            if ($cleanedText) {
                // هذا السطر السحري يزيل كل حروف التحكم الخفية ما عدا (الحروف، الأرقام، المسافات، وعلامات الترقيم)
                $cleanedText = preg_replace('/[^\p{L}\p{N}\p{Z}\p{P}\p{S}\s]/u', '', $cleanedText);
            }
            Log::info('Cleaned output: ' . json_encode($cleanedText));
            // (--- نهاية خطوة التنظيف ---)


            // (7) التحقق (استخدم النص النضيف)
            if (empty(trim($cleanedText))) {
                Log::warning('Cleaned text is empty, throwing exception.');
                throw new \Exception('Text extraction failed or PDF is empty (image?).');
            }

            // (8) الحفظ (استخدم النص النضيف)
            Log::info('Cleaned text is NOT empty, attempting to save to DB.');
            $this->document->update([
                'extracted_text' => $cleanedText, // <-- بنحفظ النص النضيف
                'status'         => 'completed',
            ]);
            Log::info('DB update successful for document: ' . $this->document->id);

        } catch (\Exception $e) {
            Log::error('Job failed for document: ' . $this->document->id . ' | Error: ' . $e->getMessage());
            $this->document->update(['status' => 'failed']);
        }
    }
}