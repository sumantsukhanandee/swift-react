<?php

namespace App\Repositories\Eloquent;

use App\Models\Vacancy;
use App\Repositories\Interfaces\ShiftsRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VacancyRepository implements ShiftsRepositoryInterface
{
     /**
     * Get all vacancies with shifts filtered by price range (optional).
     *
     * @param float|null $minPrice
     * @param float|null $maxPrice
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all(?float $minPrice = null, ?float $maxPrice = null)
    {
        $query = Vacancy::with(['shifts' => function ($query) use ($minPrice, $maxPrice) {
            if ($minPrice !== null) {
                $query->where('price', '>=', $minPrice);
            }
            if ($maxPrice !== null) {
                $query->where('price', '<=', $maxPrice);
            }
        }]);

        return $query->get();
    }

    public function find(int $id)
    {
        return Vacancy::with('shifts')->findOrFail($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
          $vacancy = Vacancy::create([
              'title' => $data['title'],
              'description' => $data['description'],
          ]);

          if (!empty($data['shifts'])) {
              foreach ($data['shifts'] as &$shift) {
                  // Convert 'date' from 'd-m-Y' to 'Y-m-d'
                  if (!empty($shift['date'])) {
                      $shift['date'] = Carbon::createFromFormat('d-m-Y', $shift['date'])->format('Y-m-d');
                  }
                  $vacancy->shifts()->create($shift);
              }
          }

          return $vacancy->load('shifts');
      });
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $vacancy = Vacancy::findOrFail($id);
            $vacancy->update([
                'title' => $data['title'],
                'description' => $data['description'],
            ]);

            // Replace shifts (could be improved with diff logic)
            $vacancy->shifts()->delete();
            if (!empty($data['shifts'])) {
                foreach ($data['shifts'] as $shift) {
                    if (!empty($shift['date'])) {
                        $shift['date'] = Carbon::createFromFormat('d-m-Y', $shift['date'])->format('Y-m-d');
                    }
                    $vacancy->shifts()->create($shift);
                }
            }

            return $vacancy->load('shifts');
        });
    }

    public function delete(int $id)
    {
        $schedule = Vacancy::findOrFail($id);
        $schedule->shifts()->delete();
        return $schedule->delete();
    }
}
