<?php

namespace App\Controller;

use App\Entity\Task;
use App\Form\TaskType;
use App\Service\TaskService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TaskController extends AbstractController
{
    public function __construct(private TaskService $taskService)
    {}

    #[Route('/tasks', name: 'app_task_list')]
    public function index(): Response
    {
        $tasks = $this->taskService->getAllTasks();
        return $this->render('task/tasksList.html.twig', [
           'title' => 'Liste des tâches',
           'tasks'=> $tasks
        ]);
    }

     #[Route('/task/add', name: 'app_task_add')]
    public function addTask(Request $request) : Response {

        $task = new Task();
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $response = $this->taskService->addTask($task);
            $this->addFlash($response['type'], $response['message']);
            return $this->redirectToRoute('app_task_add');
        }

        return $this->render('task/addTask.html.twig', [
           'title' => 'Ajouter une tâche',
           'form'=> $form->createView()
        ]);
    }
}
