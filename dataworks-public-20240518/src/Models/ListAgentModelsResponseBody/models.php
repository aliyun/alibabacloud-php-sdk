<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListAgentModelsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListAgentModelsResponseBody\models\reasoning;

class models extends Model
{
    /**
     * @var string
     */
    public $displayName;

    /**
     * @var bool
     */
    public $isDefaultFastModel;

    /**
     * @var string
     */
    public $modelId;

    /**
     * @var reasoning
     */
    public $reasoning;
    protected $_name = [
        'displayName' => 'DisplayName',
        'isDefaultFastModel' => 'IsDefaultFastModel',
        'modelId' => 'ModelId',
        'reasoning' => 'Reasoning',
    ];

    public function validate()
    {
        if (null !== $this->reasoning) {
            $this->reasoning->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->isDefaultFastModel) {
            $res['IsDefaultFastModel'] = $this->isDefaultFastModel;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->reasoning) {
            $res['Reasoning'] = null !== $this->reasoning ? $this->reasoning->toArray($noStream) : $this->reasoning;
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
        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['IsDefaultFastModel'])) {
            $model->isDefaultFastModel = $map['IsDefaultFastModel'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['Reasoning'])) {
            $model->reasoning = reasoning::fromMap($map['Reasoning']);
        }

        return $model;
    }
}
