<?php
class shopRandomgiftPluginFrontendReceiveAction extends shopFrontendAction
{
    public function execute()
    {
        $plugin = waSystem::getInstance()->getPlugin('randomgift');
        $settings = $plugin->getSettings();
        $product_ids_string = $settings['product_ids'];
        $product_ids = array_map('intval', explode(',', $product_ids_string));
        $product_ids = array_filter($product_ids);
        $selected_product = null;

        if (!empty($product_ids)) {
            $random_id = $product_ids[array_rand($product_ids)];
            $product_model = new shopProductModel();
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

        $this->view->assign('product', $selected_product);
        $this->view->assign('plugin_settings', $settings);
    }
}