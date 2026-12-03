<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\resourceRefs\attachments;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\resourceRefs\knowledgeRefs;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\resourceRefs\testObjectRefs;

class resourceRefs extends Model
{
    /**
     * @var attachments[]
     */
    public $attachments;

    /**
     * @var knowledgeRefs[]
     */
    public $knowledgeRefs;

    /**
     * @var testObjectRefs[]
     */
    public $testObjectRefs;
    protected $_name = [
        'attachments' => 'Attachments',
        'knowledgeRefs' => 'KnowledgeRefs',
        'testObjectRefs' => 'TestObjectRefs',
    ];

    public function validate()
    {
        if (\is_array($this->attachments)) {
            Model::validateArray($this->attachments);
        }
        if (\is_array($this->knowledgeRefs)) {
            Model::validateArray($this->knowledgeRefs);
        }
        if (\is_array($this->testObjectRefs)) {
            Model::validateArray($this->testObjectRefs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attachments) {
            if (\is_array($this->attachments)) {
                $res['Attachments'] = [];
                $n1 = 0;
                foreach ($this->attachments as $item1) {
                    $res['Attachments'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->knowledgeRefs) {
            if (\is_array($this->knowledgeRefs)) {
                $res['KnowledgeRefs'] = [];
                $n1 = 0;
                foreach ($this->knowledgeRefs as $item1) {
                    $res['KnowledgeRefs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->testObjectRefs) {
            if (\is_array($this->testObjectRefs)) {
                $res['TestObjectRefs'] = [];
                $n1 = 0;
                foreach ($this->testObjectRefs as $item1) {
                    $res['TestObjectRefs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Attachments'])) {
            if (!empty($map['Attachments'])) {
                $model->attachments = [];
                $n1 = 0;
                foreach ($map['Attachments'] as $item1) {
                    $model->attachments[$n1] = attachments::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['KnowledgeRefs'])) {
            if (!empty($map['KnowledgeRefs'])) {
                $model->knowledgeRefs = [];
                $n1 = 0;
                foreach ($map['KnowledgeRefs'] as $item1) {
                    $model->knowledgeRefs[$n1] = knowledgeRefs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TestObjectRefs'])) {
            if (!empty($map['TestObjectRefs'])) {
                $model->testObjectRefs = [];
                $n1 = 0;
                foreach ($map['TestObjectRefs'] as $item1) {
                    $model->testObjectRefs[$n1] = testObjectRefs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
