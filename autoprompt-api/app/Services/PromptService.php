<?php

namespace App\Services;

use App\Models\Prompt;
use Illuminate\Database\Eloquent\Collection;

class PromptService {

    //ambil prompt
    public function getAll(?string $search = null, ?string $kategori = null) {

        $query = Prompt::where('user_id', auth()->id())
                    ->orderByDesc('is_favorite')
                    ->orderByDesc('id');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ILIKE', "%{$search}%")
                ->orWhere('content', 'ILIKE', "%{$search}%")
                ->orWhere('kategori', 'ILIKE', "%{$search}%")
                // ->orWhereJsonContains('tags', $search);
                ->orWhereRaw('CAST(tags AS TEXT) ILIKE ?',['%' . $search . '%']);
            });
        }
        if ($kategori) {
            $query->where('kategori', $kategori);
        }
        return $query->paginate(25);
    }

    //simpan prompt
    public function store( array $data): Prompt {
        $data['user_id'] = auth()->id();
        return Prompt::create($data);
    }

    //menampilkan 1
    public function show(int $id): Prompt {
        return Prompt::where('user_id', auth()->id())
                    ->findOrFail($id);
    }

    //untuk update
    public function update(int $id, array $data): Prompt {
        $prompt = Prompt::where('user_id', auth()->id())
                        ->findOrFail($id);
        $prompt->update($data);
        return $prompt;
    }

    //untuk delete
    public function destroy (int $id): void {
        $prompt = Prompt::where('user_id', auth()->id())
                        ->findOrFail($id);
        $prompt->delete();
    }

    //toggle favorite
    public function toggleFavorite(int $id): Prompt {
        $prompt = Prompt::where('user_id', auth()->id())
                        ->findOrFail($id);
        $prompt->update([
            'is_favorite' => ! $prompt->is_favorite
        ]);
        return $prompt;
    }

    //record usage
    public function recordUsage(int $id): Prompt {
        $prompt = Prompt::where('user_id', auth()->id())
                        ->findOrFail($id);
        $prompt->increment('usage_count');
        return $prompt;
    }

    // private function parseTags(?string $tags): array {
    //     if (! $tags) {
    //         return [];
    //     }
    //     return array_values(
    //         array_filter(
    //             array_map('trim', explode(',', $tags))
    //         )
    //     );
    // }

}