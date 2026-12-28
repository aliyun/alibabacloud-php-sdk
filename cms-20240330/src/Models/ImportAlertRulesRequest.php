<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ImportAlertRulesRequest extends Model
{
    /**
     * @var string
     */
    public $body;

    /**
     * @var string
     */
    public $format;

    /**
     * @var string
     */
    public $importMode;

    /**
     * @var string
     */
    public $ruleConfig;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'body' => 'body',
        'format' => 'format',
        'importMode' => 'importMode',
        'ruleConfig' => 'ruleConfig',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->body) {
            $res['body'] = $this->body;
        }

        if (null !== $this->format) {
            $res['format'] = $this->format;
        }

        if (null !== $this->importMode) {
            $res['importMode'] = $this->importMode;
        }

        if (null !== $this->ruleConfig) {
            $res['ruleConfig'] = $this->ruleConfig;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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

        if (isset($map['format'])) {
            $model->format = $map['format'];
        }

        if (isset($map['importMode'])) {
            $model->importMode = $map['importMode'];
        }

        if (isset($map['ruleConfig'])) {
            $model->ruleConfig = $map['ruleConfig'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
