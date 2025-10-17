<?php
namespace Src\Controllers;
use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class HomeController extends  Controller
{
    public function index(
        RequestInterface $request,
        ResponseInterface $response
    )
    {
        $categories = ORM::for_table('category')->find_many();
        return $this->renderer->render($response, '../template/index.php', compact('categories'));
    }

    public function create(
        RequestInterface $request,
        ResponseInterface $response
    )
    {
        $categories = ORM::forTable('category')->findArray();

        return $this->renderer->render($response, 'create.php', compact('categories'));
    }

    public function store(
        RequestInterface $request,
        ResponseInterface $response
    )
    {
        $data = $request->getParsedBody();
        $sub_cat = $data['sub_cat'] != '' ? $data['sub_cat'] : null;
        ORM::forTable('category')->create(
            [
                'name' => $data['name'],
                'category_id' => $sub_cat
            ]
        )->save();

        return $response->withHeader('Location', '/home')->withStatus(302);
    }

    public function delete(
        RequestInterface $request,
        ResponseInterface $response,
        Array $args
    )
    {
        $id = $args['id'];
        ORM::forTable('category')->where('id', $id)->find_one()->delete();

        return $response->withHeader('Location', '/home')->withStatus(302);
    }

    public function update(
        RequestInterface $request,
        ResponseInterface $response,
        Array $args
    )
    {
        $data = $args['id'];
        $categories = ORM::forTable('category')->findArray();
        $find = ORM::forTable('category')->where('id', $data)->findOne();
        $subCategory = ORM::forTable('category')->where('id', $find['category_id'])->findOne();

        return $this->renderer->render($response, 'update.php', compact('categories', 'find', 'subCategory'));
    }

    public function showCategory(
        RequestInterface $request,
        ResponseInterface $response,
    )

    {
        $categories = ORM::forTable('category')->findArray();
        $temp = [];
        for($i = 0; $i < count($categories); $i++) {


            if(isset($categories[$i])){
                $id = $categories[$i]['category_id'];

               array_push($categories[$i], null);

            }
         else{
             continue;
         }

            for($j = 0; $j < count($categories); $j++) {
                if(isset($categories[$j])){
                    var_dump($categories[$i]['id']);
                    if($categories[$j]['id'] == $id){
                        $categories[$i]['0'] = $categories[$j]['name'];
                    }
                    break;
                }
            }


        }


        return $this->renderer->render($response, 'showCat.php', ['categories'=>$categories]);

    }

}