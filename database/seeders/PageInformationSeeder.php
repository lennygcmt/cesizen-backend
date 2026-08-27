<?php

namespace Database\Seeders;

use App\Models\PageInformation;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class PageInformationSeeder extends Seeder
{
    public function run(): void
    {
        $menuSante = Menu::where('libelle', 'Santé mentale')->first();
        $menuStress = Menu::where('libelle', 'Gestion du stress')->first();
        $menuPrevention = Menu::where('libelle', 'Prévention')->first();
        $menuRessources = Menu::where('libelle', 'Ressources')->first();

        PageInformation::create([
            'titre'    => 'Comprendre la santé mentale',
            'slug'     => 'comprendre-sante-mentale',
            'contenu'  => "La santé mentale est un état de bien-être dans lequel une personne peut se réaliser, surmonter les tensions normales de la vie, accomplir un travail productif et contribuer à la vie de sa communauté.\n\nSelon l'Organisation Mondiale de la Santé (OMS), la santé mentale est une composante essentielle de la santé. Elle est déterminée par des facteurs socioéconomiques, biologiques et environnementaux.\n\nPrend soin de ta santé mentale, c'est aussi important que ta santé physique. N'hésite pas à parler à un professionnel si tu traverses une période difficile.",
            'id_menu'  => $menuSante?->id,
            'publiee'  => true,
            'id_auteur' => 1,
        ]);

        PageInformation::create([
            'titre'    => 'Reconnaître les signes de détresse',
            'slug'     => 'signes-detresse-psychologique',
            'contenu'  => "Il est important de reconnaître les signes de détresse psychologique pour pouvoir agir rapidement.\n\nLes principaux signes à surveiller :\n- Tristesse persistante ou humeur dépressive\n- Anxiété excessive ou crises de panique\n- Troubles du sommeil (insomnie ou hypersomnie)\n- Perte d'appétit ou au contraire hyperphagie\n- Difficulté à se concentrer\n- Isolement social et perte d'intérêt pour les activités habituelles\n- Pensées négatives récurrentes\n\nSi vous ressentez plusieurs de ces signes sur une période prolongée, n'hésitez pas à consulter un professionnel de santé.",
            'id_menu'  => $menuSante?->id,
            'publiee'  => true,
            'id_auteur' => 1,
        ]);

        PageInformation::create([
            'titre'    => 'Comprendre le stress',
            'slug'     => 'comprendre-le-stress',
            'contenu'  => "Le stress est une réponse naturelle de l'organisme face à une situation perçue comme menaçante ou difficile. C'est un mécanisme de survie qui mobilise nos ressources physiques et mentales.\n\nLe stress devient problématique quand il est chronique. Les symptômes du stress chronique incluent :\n- Fatigue permanente\n- Maux de tête fréquents\n- Troubles digestifs\n- Irritabilité\n- Difficultés de concentration\n- Tensions musculaires\n\nIl existe des techniques efficaces pour gérer le stress : la respiration, la méditation, l'activité physique régulière et le soutien social.",
            'id_menu'  => $menuStress?->id,
            'publiee'  => true,
            'id_auteur' => 1,
        ]);

        PageInformation::create([
            'titre'    => 'Techniques anti-stress',
            'slug'     => 'techniques-anti-stress',
            'contenu'  => "Voici quelques techniques éprouvées pour réduire le stress au quotidien :\n\n1. La respiration profonde : Pratiquez des exercices de respiration comme la cohérence cardiaque (voir notre module dédié).\n\n2. La méditation de pleine conscience : Consacrez 10 minutes par jour à la méditation pour calmer votre esprit.\n\n3. L'activité physique : 30 minutes d'exercice par jour réduisent significativement le niveau de cortisol (l'hormone du stress).\n\n4. La connexion sociale : Parlez de vos préoccupations à des proches de confiance.\n\n5. La gestion du temps : Identifiez vos priorités et apprenez à dire non aux demandes non essentielles.\n\n6. Le sommeil : Respectez un rythme de sommeil régulier (7 à 9 heures par nuit).",
            'id_menu'  => $menuStress?->id,
            'publiee'  => true,
            'id_auteur' => 1,
        ]);

        PageInformation::create([
            'titre'    => 'Prévention et bien-être mental',
            'slug'     => 'prevention-bien-etre-mental',
            'contenu'  => "La prévention en santé mentale vise à réduire les facteurs de risque et à renforcer les facteurs de protection.\n\nLes piliers du bien-être mental :\n\n1. Hygiène de vie : alimentation équilibrée, sommeil suffisant, activité physique\n2. Relations sociales positives et bienveillantes\n3. Sens et épanouissement : avoir des activités qui donnent du sens à sa vie\n4. Compétences émotionnelles : apprendre à identifier et réguler ses émotions\n5. Résilience : développer sa capacité à rebondir face aux difficultés\n\nLa prévention est l'affaire de tous. Parler de santé mentale sans tabou, c'est déjà aider.",
            'id_menu'  => $menuPrevention?->id,
            'publiee'  => true,
            'id_auteur' => 1,
        ]);

        PageInformation::create([
            'titre'    => 'Numéros et ressources utiles',
            'slug'     => 'ressources-contacts-utiles',
            'contenu'  => "En cas de détresse psychologique, des ressources sont disponibles 24h/24 :\n\nNUMÉROS D'URGENCE :\n- Numéro national de prévention du suicide : 3114 (gratuit, 24h/24)\n- Urgences médicales : 15 (SAMU)\n- Gendarmerie/Police : 17\n- Pompiers : 18\n\nLIGNES D'ÉCOUTE :\n- SOS Amitié : 09 72 39 40 50\n- SOS Dépression : 3114\n- Fil Santé Jeunes : 3224 (gratuit, 9h-23h)\n\nSITES UTILES :\n- Psycom.org : information en santé mentale grand public\n- sante.gouv.fr/sante-mentale\n- Filsantejeunes.com pour les 12-25 ans\n\nN'hésitez pas à demander de l'aide. Vous n'êtes pas seul(e).",
            'id_menu'  => $menuRessources?->id,
            'publiee'  => true,
            'id_auteur' => 1,
        ]);
    }
}
