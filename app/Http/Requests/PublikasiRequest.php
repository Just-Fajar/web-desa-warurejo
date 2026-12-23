<?php

namespace App\Http\Requests;

use App\Models\Publikasi;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PublikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Proteksi guard admin sudah ditangani middleware
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        $status = $this->input('status');

        $rules = [
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:APBDes,RPJMDes,RKPDes',
            'tahun' => 'required|integer|min:2000|max:'.(date('Y') + 5),
            'deskripsi' => 'nullable|string',
            'file_dokumen' => ($isCreate ? 'required' : 'nullable').'|file|mimes:pdf|mimetypes:application/pdf|max:10240',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|mimetypes:image/jpeg,image/png|max:2048',
            'tanggal_publikasi' => 'required|date',
            'status' => 'required|in:'.implode(',', [
                Publikasi::STATUS_DRAFT,
                Publikasi::STATUS_SCHEDULED,
                Publikasi::STATUS_PUBLISHED,
            ]),
            'published_at' => 'nullable|date',
        ];

        // Pada create, jadwal wajib di masa depan; pada update dibiarkan tanpa after:now agar edit item lama tidak rusak
        if ($status === Publikasi::STATUS_SCHEDULED) {
            $rules['published_at'] = $isCreate
                ? 'required|date|after:now'
                : 'required|date';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul publikasi wajib diisi.',
            'judul.max' => 'Judul publikasi maksimal 255 karakter.',
            'kategori.required' => 'Kategori publikasi wajib dipilih.',
            'kategori.in' => 'Kategori publikasi harus APBDes, RPJMDes, atau RKPDes.',
            'tahun.required' => 'Tahun publikasi wajib diisi.',
            'tahun.integer' => 'Tahun publikasi harus berupa angka.',
            'tahun.min' => 'Tahun publikasi minimal 2000.',
            'tahun.max' => 'Tahun publikasi melebihi batas yang diizinkan.',
            'file_dokumen.required' => 'File dokumen PDF wajib diunggah.',
            'file_dokumen.file' => 'Dokumen harus berupa file.',
            'file_dokumen.mimes' => 'Format dokumen harus PDF.',
            'file_dokumen.mimetypes' => 'Isi file dokumen harus berupa PDF yang valid.',
            'file_dokumen.max' => 'Ukuran dokumen maksimal 10MB.',
            'thumbnail.image' => 'Thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Format thumbnail harus JPEG, JPG, atau PNG.',
            'thumbnail.mimetypes' => 'Isi file thumbnail harus berupa gambar JPEG atau PNG yang valid.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB.',
            'tanggal_publikasi.required' => 'Tanggal publikasi wajib diisi.',
            'tanggal_publikasi.date' => 'Format tanggal publikasi tidak valid.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi tidak valid. Pilih: Draft, Dijadwalkan, atau Published.',
            'published_at.required' => 'Tanggal jadwal publikasi wajib diisi untuk status dijadwalkan.',
            'published_at.date' => 'Format tanggal jadwal publikasi tidak valid.',
            'published_at.after' => 'Tanggal jadwal publikasi harus di masa depan.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('status') === Publikasi::STATUS_DRAFT) {
            $this->merge(['published_at' => null]);
        }
    }
}
