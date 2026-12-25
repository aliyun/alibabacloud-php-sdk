<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class PutIncidentCommandRequest extends Model
{
    /**
     * @var string
     */
    public $commandContent;

    /**
     * @var string
     */
    public $session;

    /**
     * @var string
     */
    public $token;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'commandContent' => 'commandContent',
        'session' => 'session',
        'token' => 'token',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->commandContent) {
            $res['commandContent'] = $this->commandContent;
        }

        if (null !== $this->session) {
            $res['session'] = $this->session;
        }

        if (null !== $this->token) {
            $res['token'] = $this->token;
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
        if (isset($map['commandContent'])) {
            $model->commandContent = $map['commandContent'];
        }

        if (isset($map['session'])) {
            $model->session = $map['session'];
        }

        if (isset($map['token'])) {
            $model->token = $map['token'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
