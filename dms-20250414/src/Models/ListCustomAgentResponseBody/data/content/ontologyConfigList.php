<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414\Models\ListCustomAgentResponseBody\data\content;

use AlibabaCloud\Dara\Model;

class ontologyConfigList extends Model
{
    /**
     * @var string
     */
    public $businessSpaceId;

    /**
     * @var string
     */
    public $instanceUuid;

    /**
     * @var string
     */
    public $knowledgeSpaceId;
    protected $_name = [
        'businessSpaceId' => 'BusinessSpaceId',
        'instanceUuid' => 'InstanceUuid',
        'knowledgeSpaceId' => 'KnowledgeSpaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessSpaceId) {
            $res['BusinessSpaceId'] = $this->businessSpaceId;
        }

        if (null !== $this->instanceUuid) {
            $res['InstanceUuid'] = $this->instanceUuid;
        }

        if (null !== $this->knowledgeSpaceId) {
            $res['KnowledgeSpaceId'] = $this->knowledgeSpaceId;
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
        if (isset($map['BusinessSpaceId'])) {
            $model->businessSpaceId = $map['BusinessSpaceId'];
        }

        if (isset($map['InstanceUuid'])) {
            $model->instanceUuid = $map['InstanceUuid'];
        }

        if (isset($map['KnowledgeSpaceId'])) {
            $model->knowledgeSpaceId = $map['KnowledgeSpaceId'];
        }

        return $model;
    }
}
