<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseResponseBody\data\caseRef;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseResponseBody\data\content;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseResponseBody\data\designFeatures;

class data extends Model
{
    /**
     * @var caseRef
     */
    public $caseRef;

    /**
     * @var content
     */
    public $content;

    /**
     * @var string
     */
    public $description;

    /**
     * @var designFeatures[]
     */
    public $designFeatures;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $priority;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'caseRef' => 'CaseRef',
        'content' => 'Content',
        'description' => 'Description',
        'designFeatures' => 'DesignFeatures',
        'enabled' => 'Enabled',
        'name' => 'Name',
        'priority' => 'Priority',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (null !== $this->caseRef) {
            $this->caseRef->validate();
        }
        if (null !== $this->content) {
            $this->content->validate();
        }
        if (\is_array($this->designFeatures)) {
            Model::validateArray($this->designFeatures);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caseRef) {
            $res['CaseRef'] = null !== $this->caseRef ? $this->caseRef->toArray($noStream) : $this->caseRef;
        }

        if (null !== $this->content) {
            $res['Content'] = null !== $this->content ? $this->content->toArray($noStream) : $this->content;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->designFeatures) {
            if (\is_array($this->designFeatures)) {
                $res['DesignFeatures'] = [];
                $n1 = 0;
                foreach ($this->designFeatures as $item1) {
                    $res['DesignFeatures'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->enabled) {
            $res['Enabled'] = $this->enabled;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->priority) {
            $res['Priority'] = $this->priority;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['CaseRef'])) {
            $model->caseRef = caseRef::fromMap($map['CaseRef']);
        }

        if (isset($map['Content'])) {
            $model->content = content::fromMap($map['Content']);
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DesignFeatures'])) {
            if (!empty($map['DesignFeatures'])) {
                $model->designFeatures = [];
                $n1 = 0;
                foreach ($map['DesignFeatures'] as $item1) {
                    $model->designFeatures[$n1] = designFeatures::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Enabled'])) {
            $model->enabled = $map['Enabled'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Priority'])) {
            $model->priority = $map['Priority'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
