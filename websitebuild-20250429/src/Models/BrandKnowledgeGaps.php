<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeGaps extends Model
{
    /**
     * @var BrandKnowledgeConflict[]
     */
    public $conflicts;

    /**
     * @var BrandKnowledgeMissing[]
     */
    public $missing;
    protected $_name = [
        'conflicts' => 'Conflicts',
        'missing' => 'Missing',
    ];

    public function validate()
    {
        if (\is_array($this->conflicts)) {
            Model::validateArray($this->conflicts);
        }
        if (\is_array($this->missing)) {
            Model::validateArray($this->missing);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conflicts) {
            if (\is_array($this->conflicts)) {
                $res['Conflicts'] = [];
                $n1 = 0;
                foreach ($this->conflicts as $item1) {
                    $res['Conflicts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->missing) {
            if (\is_array($this->missing)) {
                $res['Missing'] = [];
                $n1 = 0;
                foreach ($this->missing as $item1) {
                    $res['Missing'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Conflicts'])) {
            if (!empty($map['Conflicts'])) {
                $model->conflicts = [];
                $n1 = 0;
                foreach ($map['Conflicts'] as $item1) {
                    $model->conflicts[$n1] = BrandKnowledgeConflict::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Missing'])) {
            if (!empty($map['Missing'])) {
                $model->missing = [];
                $n1 = 0;
                foreach ($map['Missing'] as $item1) {
                    $model->missing[$n1] = BrandKnowledgeMissing::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
