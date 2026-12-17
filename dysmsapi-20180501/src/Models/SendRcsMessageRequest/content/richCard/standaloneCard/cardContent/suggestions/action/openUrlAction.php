<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\action;

use AlibabaCloud\Dara\Model;

class openUrlAction extends Model
{
    /**
     * @var string
     */
    public $application;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $url;

    /**
     * @var string
     */
    public $webviewViewMode;
    protected $_name = [
        'application' => 'Application',
        'description' => 'Description',
        'url' => 'Url',
        'webviewViewMode' => 'WebviewViewMode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->application) {
            $res['Application'] = $this->application;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->url) {
            $res['Url'] = $this->url;
        }

        if (null !== $this->webviewViewMode) {
            $res['WebviewViewMode'] = $this->webviewViewMode;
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
        if (isset($map['Application'])) {
            $model->application = $map['Application'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        if (isset($map['WebviewViewMode'])) {
            $model->webviewViewMode = $map['WebviewViewMode'];
        }

        return $model;
    }
}
