<?php

namespace EnfamApp\Model;

// abstract class Model
// {
//     public $active = true;
// }

use AllowDynamicProperties;
use stdClass;

#[AllowDynamicProperties]
class Model extends stdClass {
    public $active = true;
}
