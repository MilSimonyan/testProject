<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Task;

class TaskRepository extends BaseRepository
{
    /**
     * @param \App\Models\Task $task
     */
    public function __construct(Task $task)
    {
        $this->model = $task;
    }

    /**
     * @param $projectId
     *
     * @return mixed
     */
    public function getAllByProject($projectId = null): mixed
    {
        return $this->model
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->orderBy('priority')
            ->get();
    }

    /**
     * @param array $data
     *
     * @return mixed
     */
    public function createTask(array $data): mixed
    {
        $data['priority'] = $this->model->max('priority') + 1;

        return $this->create($data);
    }

    /**
     * @param array $ids
     *
     * @return void
     */
    public function reOrder(array $ids): void
    {
        foreach ($ids as $index => $id) {
            $this->model->where('id', $id)->update([
                'priority' => $index + 1
            ]);
        }
    }
}
