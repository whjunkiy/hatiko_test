<?php

class shopRandomgiftPluginFrontendSendController extends waJsonController
{
    public function execute()
    {
        $action = $_REQUEST['action'];
        $product_model = new shopProductModel();

        if ($action === 'roll') {
            $plugin = waSystem::getInstance()->getPlugin('randomgift');
            $settings = $plugin->getSettings();
            $product_ids_string = $settings['product_ids'];
            $product_ids = array_map('intval', explode(',', $product_ids_string));
            $product_ids = array_filter($product_ids);
            $selected_product = null;

            if (!empty($product_ids)) {
                $random_id = $product_ids[array_rand($product_ids)];
                $product = $product_model->getById($random_id);

                if ($product) {
                    $product_images_model = new shopProductImagesModel();
                    $images = $product_images_model->getImages($random_id);

                    if ($images) {
                        $product['images'] = $images;
                        $product['image'] = reset($images);
                    }

                    $selected_product = new shopProduct($product);
                }
            }

            $view = waSystem::getInstance()->getView();
            $view->assign('product', $selected_product);

            $template_path = wa()->getAppPath('plugins/randomgift/templates/FrontendIndex.html', 'shop');

            $html_output = $view->fetch($template_path);

            $this->response = [
                'result' => $html_output,
            ];
        } else {
            $email = $_REQUEST['email'];
            $productId = $_REQUEST['giftId'];
            $product = $product_model->getById($productId);

            $view = waSystem::getInstance()->getView();
            $view->assign('product', $product);

            $template_path = wa()->getAppPath('plugins/randomgift/templates/FrontendMail.html', 'shop');

            $html_output = $view->fetch($template_path);

            $message = new waMailMessage("Ваш подарок!", $html_output);
            $message->setTo($email);
            $message->setFrom('your-email@your-domain.com', 'Your Name');
            $message->send();

            $this->response = [
                'result' => 'ok',
            ];
        }
    }
}