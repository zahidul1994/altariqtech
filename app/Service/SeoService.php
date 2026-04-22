<?php
namespace App\Service;
use Illuminate\Support\Facades\Log;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\OpenGraph;


class SeoService
{
    public static function indexSeo($data,$path){

         SEOMeta::setRobots('index, follow');
        OpenGraph::addProperty('type', 'website');
        JsonLd::setType('website');
        SEOTools::setTitle($data['meta_title']);
        SEOTools::setDescription($data['meta_description']);
        SEOMeta::addKeyword($data['keyword']);
        OpenGraph::addImage($data['image'] ?? $data['photo'], ['height' => 315, 'width' => 600]);
        SEOTools::opengraph()->setUrl(url($path));
  }

  public static function showSeo($data,$path){
       SEOMeta::setRobots('index, follow');
        OpenGraph::addProperty('type', 'website');
        SEOTools::setTitle($data['meta_title']);
        SEOTools::setDescription($data['meta_description']);
        SEOMeta::addKeyword($data['keyword']);
        OpenGraph::addImage($data['image'] ?? $data['photo'], ['height' => 315, 'width' => 600]);
        SEOTools::opengraph()->setUrl(url($path));
        if(filled($data->json_schema)){
         $json = json_decode($data->json_schema, true);
      if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
            JsonLd::addValues($json);
      }
        }else{
             JsonLd::setType('website');
        }
  }


}
