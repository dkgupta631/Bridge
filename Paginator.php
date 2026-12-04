<?php

class Paginator
{
    public $limit = 50;
    public $offset = 0;
    private $total_count = 0;
    private $next = false;
    private $prev = false;
    private $page = 1;
    private $base_url = "";

    public function __construct($page, $base_url = '')
    {
        $this->base_url = $base_url;
        if ($page >= 1) {
            $this->page = $page;

            if ($page > 1) {
                $this->prev = true;
            }
            $this->offset = ((int)$this->page - 1) * $this->limit;
        }
    }

    public function setTotalCount($total_count)
    {
        $this->total_count = $total_count;
        if (($this->offset + $this->limit) < $this->total_count) {
            $this->next = true;
        }
    }

    public function hasNext()
    {
        return $this->next;
    }

    public function hasPrevious()
    {
        return $this->prev;
    }

    public function getNextUrl()
    {
        $base_url = ( isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']=='on' ? 'https' : 'http' ) . '://' .  $_SERVER['HTTP_HOST'];
        $url = $base_url . $_SERVER["REQUEST_URI"];

        $parsed = parse_url($url);
        $query = $parsed['query'];

        parse_str($query, $params);

        unset($params['page']);
        $string = http_build_query($params);

       // $actual_link = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

        return (!empty($this->base_url) ? $this->base_url : "") . '?page=' . ($this->page + 1).'&'.$string;
    }

    public function getPrevUrl()
    {
        $base_url = ( isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']=='on' ? 'https' : 'http' ) . '://' .  $_SERVER['HTTP_HOST'];
        $url = $base_url . $_SERVER["REQUEST_URI"];

        $parsed = parse_url($url);
        $query = $parsed['query'];

        parse_str($query, $params);

        unset($params['page']);
        $string = http_build_query($params);
        return (!empty($this->base_url) ? $this->base_url : "") . '?page=' . ($this->page - 1).'&'.$string;
    }
}

