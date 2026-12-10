<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Appstreamcenter\V20210901\Models\ListModelProviderTemplatesResponseBody\data;

use AlibabaCloud\Dara\Model;

class modelTemplates extends Model
{
    /**
     * @var string
     */
    public $modelTemplateId;

    /**
     * @var string
     */
    public $modelTemplateName;
    protected $_name = [
        'modelTemplateId' => 'ModelTemplateId',
        'modelTemplateName' => 'ModelTemplateName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->modelTemplateId) {
            $res['ModelTemplateId'] = $this->modelTemplateId;
        }

        if (null !== $this->modelTemplateName) {
            $res['ModelTemplateName'] = $this->modelTemplateName;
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
        if (isset($map['ModelTemplateId'])) {
            $model->modelTemplateId = $map['ModelTemplateId'];
        }

        if (isset($map['ModelTemplateName'])) {
            $model->modelTemplateName = $map['ModelTemplateName'];
        }

        return $model;
    }
}
