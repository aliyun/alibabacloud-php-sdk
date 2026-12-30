<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class UpdateAlertRuleTemplateRequest extends Model
{
    /**
     * @var string
     */
    public $body;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var AlertRuleTemplateBody
     */
    public $templateBody;

    /**
     * @var string
     */
    public $uuid;
    protected $_name = [
        'body' => 'body',
        'lang' => 'lang',
        'templateBody' => 'templateBody',
        'uuid' => 'uuid',
    ];

    public function validate()
    {
        if (null !== $this->templateBody) {
            $this->templateBody->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->body) {
            $res['body'] = $this->body;
        }

        if (null !== $this->lang) {
            $res['lang'] = $this->lang;
        }

        if (null !== $this->templateBody) {
            $res['templateBody'] = null !== $this->templateBody ? $this->templateBody->toArray($noStream) : $this->templateBody;
        }

        if (null !== $this->uuid) {
            $res['uuid'] = $this->uuid;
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
        if (isset($map['body'])) {
            $model->body = $map['body'];
        }

        if (isset($map['lang'])) {
            $model->lang = $map['lang'];
        }

        if (isset($map['templateBody'])) {
            $model->templateBody = AlertRuleTemplateBody::fromMap($map['templateBody']);
        }

        if (isset($map['uuid'])) {
            $model->uuid = $map['uuid'];
        }

        return $model;
    }
}
