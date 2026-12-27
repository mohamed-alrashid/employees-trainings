<?php

namespace App\Controller;

use App\Entity\Training;
use App\Form\TrainingType;
use App\Repository\TrainingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/training')]
#[IsGranted('ROLE_USER')]
class TrainingController extends AbstractController
{

    #[Route('/', name: 'app_training_index', methods: ['GET'])]
    public function index(TrainingRepository $trainingRepository): Response
    {
        $employee = $this->getUser();
        return $this->render('training/index.html.twig', [
            'trainings' => $trainingRepository->findAvailableOrSubscribed($employee),
        ]);
    }

    #[Route('/new', name: 'app_training_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $training = new Training();
        $form = $this->createForm(TrainingType::class, $training);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($training);
            $entityManager->flush();

            return $this->redirectToRoute('app_training_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('training/new.html.twig', [
            'training' => $training,
            'form' => $form,
        ]);
    }

    #[Route('/{code}', name: 'app_training_show', methods: ['GET'])]
    public function show(Training $training): Response
    {
        return $this->render('training/show.html.twig', [
            'training' => $training,
        ]);
    }

    #[Route('/{code}/edit', name: 'app_training_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Training $training, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TrainingType::class, $training);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_training_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('training/edit.html.twig', [
            'training' => $training,
            'form' => $form,
        ]);
    }

    #[Route('/{code}', name: 'app_training_delete', methods: ['POST'])]
    public function delete(Request $request, Training $training, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$training->getCode(), $request->request->get('_token'))) {
            $entityManager->remove($training);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_training_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{code}/unsubscribe', name: 'app_training_unsubscribe', methods: ['POST'])]
    public function unsubscribeForTraining(Request $request, Training $training, EntityManagerInterface $entityManager): Response
    {

        $employee = $this->getUser(); 
        
        if($training->getEmployees()->contains($employee)){
            $training->removeEmployee($employee);
            $entityManager->flush();

            $this->addFlash('success', 'vous avez bien été désinscrit de la formation.');
        }else{
            $this->addFlash('error', 'échec : vous n êtes pas inscrit à cette formation' );
        }

        return $this->redirectToRoute('app_training_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{code}/subscribe', name: 'app_training_subscribe', methods: ['POST'])]
    public function subscribeForTraining(Request $request, Training $training, EntityManagerInterface $entityManager): Response
    {

        $employee = $this->getUser(); 
        
        $hasFreePlaces = ($training->getPlaces() === -1) || ($training->getPlaces() > count($training->getEmployees()));
        if(!$training->getEmployees()->contains($employee) && $hasFreePlaces){
            $training->addEmployee($employee);
            $entityManager->flush();

            $this->addFlash('success', 'vous avez bien été inscrit de la formation.');
        }else{
            $this->addFlash('error', 'échec : inscription impossible déjà inscrit' );
        }

        return $this->redirectToRoute('app_training_index', [], Response::HTTP_SEE_OTHER);
    }

}
