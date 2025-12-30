<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Jika tabel belum ada, buat tabel baru
        if (!Schema::hasTable('log_sisduk_files')) {
            Schema::create('log_sisduk_files', function (Blueprint $table) {
                $table->id();
                $table->foreignId('log_sisduk_id')->constrained('log_sisduk')->onDelete('cascade');
                $table->string('file_name');
                $table->string('file_path');
                $table->bigInteger('file_size')->default(0);
                $table->enum('file_type', ['foto', 'dokumen'])->default('dokumen');
                $table->enum('uploaded_by', ['user', 'admin'])->default('user');
                $table->string('mime_type')->nullable();
                $table->timestamps();

                $table->index(['log_sisduk_id', 'file_type']);
                $table->index(['log_sisduk_id', 'uploaded_by']);
            });
        }

        // Jika tabel sudah ada, tambahkan kolom yang missing
        if (Schema::hasTable('log_sisduk_files')) {
            Schema::table('log_sisduk_files', function (Blueprint $table) {
                // Cek dan tambahkan kolom jika belum ada
                if (!Schema::hasColumn('log_sisduk_files', 'uploaded_by')) {
                    $table->enum('uploaded_by', ['user', 'admin'])->default('user')->after('file_type');
                }

                if (!Schema::hasColumn('log_sisduk_files', 'mime_type')) {
                    $table->string('mime_type')->nullable()->after('uploaded_by');
                }
            });
        }

        // Update tabel log_sisduk jika perlu
        if (Schema::hasTable('log_sisduk')) {
            Schema::table('log_sisduk', function (Blueprint $table) {
                if (!Schema::hasColumn('log_sisduk', 'admin_id')) {
                    $table->foreignId('admin_id')->nullable()->constrained('users')->onDelete('set null')->after('respon_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('log_sisduk_files', function (Blueprint $table) {
            if (Schema::hasColumn('log_sisduk_files', 'uploaded_by')) {
                $table->dropColumn('uploaded_by');
            }
            if (Schema::hasColumn('log_sisduk_files', 'mime_type')) {
                $table->dropColumn('mime_type');
            }
        });

        Schema::table('log_sisduk', function (Blueprint $table) {
            if (Schema::hasColumn('log_sisduk', 'admin_id')) {
                $table->dropForeign(['admin_id']);
                $table->dropColumn('admin_id');
            }
        });
    }
};
