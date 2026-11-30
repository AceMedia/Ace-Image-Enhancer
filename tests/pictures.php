<?php
// Run with wp eval-file against the disposable localhost WordPress fixture.
if ('127.0.0.1' !== wp_parse_url(home_url(), PHP_URL_HOST)) throw new RuntimeException('Local test site required');
$assert = static function ($ok, $label) {
    if (!$ok) throw new RuntimeException($label);
    echo "PASS $label\n";
};
$up = wp_upload_dir();
$folder = 'lens-picture-' . wp_generate_uuid4();
$dir = $up['basedir'] . '/' . $folder;
$url = $up['baseurl'] . '/' . $folder;
wp_mkdir_p($dir);
$pixel = imagecreatetruecolor(16, 16);
imagepng($pixel, "$dir/image.png");
imagepng($pixel, "$dir/small.png");
imagewebp($pixel, "$dir/image.webp");
$lens = new Ace_Image_Enhancer();
$img = '<img src="'.$url.'/image.png" srcset="'.$url.'/image.png 16w, '.$url.'/small.png 8w" sizes="16px" alt="a > b" loading="lazy" width="16" height="16">';
$picture = $lens->serve_pictures($img);
$assert(strpos($picture, '<picture><source type="image/webp" srcset="'.$url.'/image.webp 16w" sizes="16px">') === 0 && strpos($picture, $img.'</picture>') !== false, 'partial responsive set and original attributes');
$assert($lens->serve_pictures($picture) === $picture, 'idempotent');
foreach (['<picture>'.$img.'</picture>', '<!--'.$img.'-->', '<script>let text='.wp_json_encode($img).';</script>', '<noscript>'.$img.'</noscript>', '<template>'.$img.'</template>', str_replace($url, 'https://unrelated.invalid'.wp_parse_url($url, PHP_URL_PATH), $img)] as $protected) {
    $assert($lens->serve_pictures($protected) === $protected, 'protected markup or external host');
}
$direct = $lens->serve_webp_images([$url.'/image.png', 16, 16, false], 0, 'full', false);
$assert($direct[0] === $url.'/image.webp', 'direct attachment URL');
$assert(strpos($lens->serve_pictures('<img src="'.$direct[0].'">'), '<img src="'.$url.'/image.png">') !== false, 'original restored for template image');
file_put_contents(ABSPATH.'lens-test.html', '<!doctype html><html><body>'.$picture.'</body></html>');
$options = (array) get_option('ace_image_enhancer_options');
if (function_exists('imageavif')) {
    imageavif($pixel, "$dir/image.avif");
    update_option('ace_image_enhancer_options', array_merge($options, ['image_format'=>'avif']));
    $avif = (new Ace_Image_Enhancer())->serve_pictures($img);
    $assert(strpos($avif, '<source type="image/avif"') !== false, 'AVIF negotiation');
    file_put_contents(ABSPATH.'lens-avif.html', '<!doctype html><html><body>'.$avif.'</body></html>');
    update_option('ace_image_enhancer_options', $options);
}
$bare = '<img src="'.$url.'/unknown.webp">';
$assert($lens->serve_pictures($bare) === $bare, 'native modern image with unknown original');
$missing = '<img src="'.$url.'/deleted.png">';
imagewebp($pixel, "$dir/deleted.webp");
$assert($lens->serve_pictures($missing) === $missing, 'missing original');
$token = $lens->serve_pictures('<img src="'.$url.'/image.png?file=a.jpg">');
$assert(strpos($token, '/image.webp?file=a.jpg') !== false, 'query preserved');
$id = wp_insert_attachment(['post_title'=>'Lens responsive fixture','post_mime_type'=>'image/png','post_status'=>'inherit'], "$dir/image.png");
wp_update_attachment_metadata($id, ['file'=>"$folder/image.png",'width'=>16,'height'=>16,'sizes'=>['thumbnail'=>['file'=>'small.png','width'=>8,'height'=>8,'mime-type'=>'image/png']]]);
imagewebp($pixel, "$dir/small.webp");
wp_cache_delete('modern_exists_webp_' . md5("$dir/small.webp"), 'ace_image_enhancer');
$lens->serve_webp_images([$url.'/image.png', 16, 16, false], $id, 'full', false);
$responsive = $lens->serve_pictures('<img src="'.$url.'/image.webp" srcset="'.$url.'/small.webp 8w, '.$url.'/image.webp 16w">');
$assert(strpos($responsive, '/small.webp 8w') !== false && strpos($responsive, '/small.png 8w') !== false, 'Core attachment responsive originals');
