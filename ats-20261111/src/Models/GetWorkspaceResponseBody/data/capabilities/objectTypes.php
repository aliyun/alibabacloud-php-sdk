<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\capabilities;

use AlibabaCloud\Dara\Model;

class objectTypes extends Model
{
    /**
     * @var string
     */
    public $objectType;

    /**
     * @var bool
     */
    public $supportsCaseGeneration;

    /**
     * @var bool
     */
    public $supportsConversationTesting;

    /**
     * @var bool
     */
    public $supportsStructuredTesting;
    protected $_name = [
        'objectType' => 'ObjectType',
        'supportsCaseGeneration' => 'SupportsCaseGeneration',
        'supportsConversationTesting' => 'SupportsConversationTesting',
        'supportsStructuredTesting' => 'SupportsStructuredTesting',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->objectType) {
            $res['ObjectType'] = $this->objectType;
        }

        if (null !== $this->supportsCaseGeneration) {
            $res['SupportsCaseGeneration'] = $this->supportsCaseGeneration;
        }

        if (null !== $this->supportsConversationTesting) {
            $res['SupportsConversationTesting'] = $this->supportsConversationTesting;
        }

        if (null !== $this->supportsStructuredTesting) {
            $res['SupportsStructuredTesting'] = $this->supportsStructuredTesting;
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
        if (isset($map['ObjectType'])) {
            $model->objectType = $map['ObjectType'];
        }

        if (isset($map['SupportsCaseGeneration'])) {
            $model->supportsCaseGeneration = $map['SupportsCaseGeneration'];
        }

        if (isset($map['SupportsConversationTesting'])) {
            $model->supportsConversationTesting = $map['SupportsConversationTesting'];
        }

        if (isset($map['SupportsStructuredTesting'])) {
            $model->supportsStructuredTesting = $map['SupportsStructuredTesting'];
        }

        return $model;
    }
}
