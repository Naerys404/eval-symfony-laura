<?php

namespace App\Service;

use App\Entity\Task;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class TaskService  
{
    public function __construct(
        private TaskRepository $taskRepository,
        private EntityManagerInterface $em
        ){}

    public function addTask(Task $task): array{

        if(!$task){
            throw new \Exception("La tâche n'existe pas.");
        }

        if ($this->taskRepository->findOneBy(["title" => $task->getTitle()])) {
            return ["type"=>"danger", "message"=> "La tâche existe déjà."];
        }

        try{
            $task->setStatus(false);
            $this->em->persist($task);
            $this->em->flush();

            return ["type"=>"success", "message"=> "La tâche a bien été ajoutée."];
        }catch(Exception $e){
            throw new \Exception("Une erreur est survenue lors de l'enregistrement de la tâche.");
        }
       
    }

    public function getAllTasks(): array {
        try{
            $tasks = $this->taskRepository->findAll();
            return $tasks;
        } catch(Exception $e){
            throw new \Exception("La liste des tâches n'a pas pu être importée.");
        }
    }
}
