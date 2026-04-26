<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Kanji;
use App\Models\Vocabulary;
use App\Models\Sentence;

class ImportDataKanji extends Command
{
    protected $signature = 'import:kanji-data';
    protected $description = 'Import File CSV ke Database (Versi Filter Angka)';

    public function handle()
    {
        ini_set('auto_detect_line_endings', true);
        $this->info('🚀 Memulai proses import dengan Filter Angka...');

        // ==========================================
        // 1. IMPORT KANJI
        // ==========================================
        $this->importData('kanji.csv', 'Kanji', function($row) {
            $id = trim($row[0] ?? '');
            
            // JURUS 3: Pastikan ID adalah angka! 
            // Kalau isinya "Category" atau tulisan header, lewati!
            if (!is_numeric($id)) return; 

            Kanji::updateOrCreate(
                ['id' => $id],
                [
                    'character'          => trim($row[1] ?? '-'),
                    'onyomi'             => trim($row[2] ?? ''),
                    'kunyomi'            => trim($row[3] ?? ''),
                    'english_meaning'    => trim($row[4] ?? ''),
                    'japanese_example'   => trim($row[5] ?? ''),
                    'category'           => trim($row[6] ?? 'Umum'),
                    'indonesian_meaning' => '' 
                ]
            );
        });

        // ==========================================
        // 2. IMPORT VOCABULARY
        // ==========================================
        $this->importData('vocab.csv', 'Vocabulary', function($row) {
            $id = trim($row[0] ?? '');
            if (!is_numeric($id)) return;

            $kanjiId = trim($row[4] ?? 0);
            if (!Kanji::find($kanjiId)) return;

            Vocabulary::updateOrCreate(
                ['id' => $id],
                [
                    'kanji_id' => $kanjiId,
                    'word'     => trim($row[1] ?? '-'),
                    'reading'  => trim($row[2] ?? ''),
                    'meaning'  => trim($row[3] ?? '-'),
                    'category' => 'Umum' 
                ]
            );
        });

        // ==========================================
        // 3. IMPORT SENTENCES
        // ==========================================
        $this->importData('kalimat.csv', 'Sentence', function($row) {
            $id = trim($row[0] ?? '');
            if (!is_numeric($id)) return;

            $kanjiId = trim($row[3] ?? 0);
            if (!Kanji::find($kanjiId)) return;

            Sentence::updateOrCreate(
                ['id' => $id],
                [
                    'kanji_id'    => $kanjiId,
                    'sentence_jp' => trim($row[1] ?? '-'),
                    'sentence_en' => trim($row[2] ?? '-'),
                ]
            );
        });

        $this->info('🎉 SEMUA DATA BERHASIL DI-IMPORT!');
    }

    /**
     * Fungsi Bantuan 
     */
    private function importData($filename, $modelName, $callback)
    {
        $path = storage_path("app/{$filename}");
        if (!file_exists($path)) {
            $this->error("❌ File {$filename} tidak ditemukan.");
            return;
        }

        $this->line("Sedang membaca {$filename}...");
        $file = fopen($path, 'r');
        
        fgetcsv($file, 0, ';'); 

        DB::beginTransaction();
        try {
            $count = 0;
            while (($row = fgetcsv($file, 0, ';')) !== false) {
                if (empty(array_filter($row))) continue; 
                
                $callback($row);
                $count++; // Hitungan berhasil
            }
            DB::commit();
            // Pesan sukses yang rapi
            $this->info("✅ Proses {$modelName} selesai diperiksa!");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("🚨 Gagal import {$filename}: " . $e->getMessage());
        }
        fclose($file);
    }
}