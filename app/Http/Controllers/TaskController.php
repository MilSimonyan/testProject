<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Repositories\TaskRepository;

class TaskController extends Controller
{
    public function __construct(
        private TaskRepository $taskRepository
    ) {
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index(Request $request): View|Factory
    {
        return view('tasks.index', [
            'tasks'     => $this->taskRepository->getAllByProject($request->project_id),
            'projects'  => Project::all(),
            'projectId' => $request->project_id
        ]);
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $this->taskRepository->createTask($request->only('name', 'project_id'));

        return back();
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Task         $task
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->taskRepository->update($task, $request->only('name', 'project_id'));

        return back();
    }

    /**
     * @param \App\Models\Task $task
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Task $task): RedirectResponse
    {
        $this->taskRepository->delete($task);

        return back();
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function reorder(Request $request): JsonResponse
    {
        $tasks = $request->get('tasks');

        $this->taskRepository->reorder($tasks);

        return response()->json(['status' => 'ok']);
    }
}