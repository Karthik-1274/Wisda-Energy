<?php

namespace Config;

class Paths
{
    public string $systemDirectory = SYSTEMPATH;
    public string $appDirectory = APPPATH;
    public string $writableDirectory = WRITEPATH;
    public string $testsDirectory = ROOTPATH . 'tests';
    public string $viewDirectory = APPPATH . 'Views';
}
