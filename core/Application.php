<?php

namespace app\core;

use app\core\Router;
use app\core\Request; 

class Application
{
    public Router $router;
    public Request $request;

    public function __construct()
    {
        // 1. Khởi tạo đối tượng Request
        $this->request = new Request(); 

        // 2. Khởi tạo đối tượng Router VÀ TRUYỀN đối tượng Request vào
        $this->router = new Router($this->request);
    }

    public function run()
    {
        // Khi ứng dụng chạy, nó gọi phương thức resolve() của Router
        // để xử lý yêu cầu và trả về nội dung
        $this->router->resolve();
    }
}