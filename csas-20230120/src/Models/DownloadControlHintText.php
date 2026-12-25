<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models;

use AlibabaCloud\Dara\Model;

class DownloadControlHintText extends Model
{
    /**
     * @var string
     */
    public $alertContent;

    /**
     * @var string
     */
    public $alertTitle;
    protected $_name = [
        'alertContent' => 'AlertContent',
        'alertTitle' => 'AlertTitle',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertContent) {
            $res['AlertContent'] = $this->alertContent;
        }

        if (null !== $this->alertTitle) {
            $res['AlertTitle'] = $this->alertTitle;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['AlertContent'])) {
            $model->alertContent = $map['AlertContent'];
        }

        if (isset($map['AlertTitle'])) {
            $model->alertTitle = $map['AlertTitle'];
        }

        return $model;
    }
}
