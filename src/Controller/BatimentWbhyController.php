<?php

namespace App\Controller;
use App\Entity\BatimentBenhajyahiaWajd;
use App\Form\AddBatimentType;
use App\Repository\BatimentBenhajyahiaWajdRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;



final class BatimentWbhyController extends AbstractController
{
    #[Route('/batiment/wbhy', name: 'app_batiment_wbhy')]
    public function index(): Response
    {
        return $this->render('batiment_wbhy/index.html.twig', [
            'controller_name' => 'BatimentWbhyController',
        ]);
    }

    #[Route('/batiment/list', name: 'app_batiment_list')]
    public function list(BatimentBenhajyahiaWajdRepository $batimentRepository): Response
    {   
        $batiments = $batimentRepository->findAll();
        return $this->render('batiment_wbhy/list.html.twig', [
            'batiments' => $batiments,
        ]);
    }

     #[Route('/batiment/details/{id}', name: 'app_batiment_details')]
    public function details($id, BatimentBenhajyahiaWajdRepository $batimentRepository): Response{
        $batiment = $batimentRepository->find($id);
        return $this->render('batiment_wbhy/details.html.twig', [
            "batiment" => $batiment,
            "title" => "Batiment Details",
        ]);
    }

     #[Route('/batiment/create', name:'app_batiment_create')]
    public function createBatiment(Request $request, EntityManagerInterface $em){
        $batiment = new BatimentBenhajyahiaWajd();
        $form= $this->createForm(AddBatimentType::class, $batiment);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($batiment);
            $em->flush();
            return $this->redirectToRoute('app_batiment_list');
        }
        return $this->render('batiment_wbhy/form.html.twig', [
            "title" => "Create Batiment",
            "form" => $form
        ]);
    }

    #[Route('/batiment/update/{id}', name:'app_batiment_update')]
    public function updateBatiment($id, Request $request, BatimentBenhajyahiaWajdRepository $batimentRepository, EntityManagerInterface $em){
        $batiment = $batimentRepository->find($id);
        //$batiment->setEmail('test@gmail.commmm');
        $form= $this->createForm(AddBatimentType::class, $batiment);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            //$em->persist($batiment);
            $em->flush();
            return $this->redirectToRoute('app_batiment_list');
        }
        return $this->render('batiment_wbhy/form.html.twig', [
            "title" => "Update Batiment",
            "form" => $form
        ]);
    }

    #[Route('/batiment/delete/{id}', name:'app_batiment_delete')]
    public function deleteBatiment($id, EntityManagerInterface $em, BatimentBenhajyahiaWajdRepository $batimentRepository){
        $batiment = $batimentRepository->find($id);
        $em->remove($batiment);
        $em->flush();
        return $this->redirectToRoute('app_batiment_list');
    }
}
