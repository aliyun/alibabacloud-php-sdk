<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeProfileAnalysis extends Model
{
    /**
     * @var string
     */
    public $advantages;

    /**
     * @var int
     */
    public $baseVersion;

    /**
     * @var string
     */
    public $description;

    /**
     * @var BrandKnowledgeProfileEvidence[]
     */
    public $evidence;

    /**
     * @var string[]
     */
    public $excludedMaterials;

    /**
     * @var BrandKnowledgeProfileFaq[]
     */
    public $faqs;

    /**
     * @var BrandKnowledgeProfile
     */
    public $impression;

    /**
     * @var string[]
     */
    public $keywords;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $positioning;

    /**
     * @var string
     */
    public $products;

    /**
     * @var BrandKnowledgeQuestion[]
     */
    public $questions;

    /**
     * @var string[]
     */
    public $readPageIds;

    /**
     * @var string[]
     */
    public $sourceDocumentIds;

    /**
     * @var string
     */
    public $targetAudience;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string[]
     */
    public $unreadPageIds;

    /**
     * @var string
     */
    public $writingTone;
    protected $_name = [
        'advantages' => 'Advantages',
        'baseVersion' => 'BaseVersion',
        'description' => 'Description',
        'evidence' => 'Evidence',
        'excludedMaterials' => 'ExcludedMaterials',
        'faqs' => 'Faqs',
        'impression' => 'Impression',
        'keywords' => 'Keywords',
        'name' => 'Name',
        'positioning' => 'Positioning',
        'products' => 'Products',
        'questions' => 'Questions',
        'readPageIds' => 'ReadPageIds',
        'sourceDocumentIds' => 'SourceDocumentIds',
        'targetAudience' => 'TargetAudience',
        'taskId' => 'TaskId',
        'unreadPageIds' => 'UnreadPageIds',
        'writingTone' => 'WritingTone',
    ];

    public function validate()
    {
        if (\is_array($this->evidence)) {
            Model::validateArray($this->evidence);
        }
        if (\is_array($this->excludedMaterials)) {
            Model::validateArray($this->excludedMaterials);
        }
        if (\is_array($this->faqs)) {
            Model::validateArray($this->faqs);
        }
        if (null !== $this->impression) {
            $this->impression->validate();
        }
        if (\is_array($this->keywords)) {
            Model::validateArray($this->keywords);
        }
        if (\is_array($this->questions)) {
            Model::validateArray($this->questions);
        }
        if (\is_array($this->readPageIds)) {
            Model::validateArray($this->readPageIds);
        }
        if (\is_array($this->sourceDocumentIds)) {
            Model::validateArray($this->sourceDocumentIds);
        }
        if (\is_array($this->unreadPageIds)) {
            Model::validateArray($this->unreadPageIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->advantages) {
            $res['Advantages'] = $this->advantages;
        }

        if (null !== $this->baseVersion) {
            $res['BaseVersion'] = $this->baseVersion;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->evidence) {
            if (\is_array($this->evidence)) {
                $res['Evidence'] = [];
                $n1 = 0;
                foreach ($this->evidence as $item1) {
                    $res['Evidence'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->excludedMaterials) {
            if (\is_array($this->excludedMaterials)) {
                $res['ExcludedMaterials'] = [];
                $n1 = 0;
                foreach ($this->excludedMaterials as $item1) {
                    $res['ExcludedMaterials'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->faqs) {
            if (\is_array($this->faqs)) {
                $res['Faqs'] = [];
                $n1 = 0;
                foreach ($this->faqs as $item1) {
                    $res['Faqs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->impression) {
            $res['Impression'] = null !== $this->impression ? $this->impression->toArray($noStream) : $this->impression;
        }

        if (null !== $this->keywords) {
            if (\is_array($this->keywords)) {
                $res['Keywords'] = [];
                $n1 = 0;
                foreach ($this->keywords as $item1) {
                    $res['Keywords'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->positioning) {
            $res['Positioning'] = $this->positioning;
        }

        if (null !== $this->products) {
            $res['Products'] = $this->products;
        }

        if (null !== $this->questions) {
            if (\is_array($this->questions)) {
                $res['Questions'] = [];
                $n1 = 0;
                foreach ($this->questions as $item1) {
                    $res['Questions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->readPageIds) {
            if (\is_array($this->readPageIds)) {
                $res['ReadPageIds'] = [];
                $n1 = 0;
                foreach ($this->readPageIds as $item1) {
                    $res['ReadPageIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceDocumentIds) {
            if (\is_array($this->sourceDocumentIds)) {
                $res['SourceDocumentIds'] = [];
                $n1 = 0;
                foreach ($this->sourceDocumentIds as $item1) {
                    $res['SourceDocumentIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetAudience) {
            $res['TargetAudience'] = $this->targetAudience;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->unreadPageIds) {
            if (\is_array($this->unreadPageIds)) {
                $res['UnreadPageIds'] = [];
                $n1 = 0;
                foreach ($this->unreadPageIds as $item1) {
                    $res['UnreadPageIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->writingTone) {
            $res['WritingTone'] = $this->writingTone;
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
        if (isset($map['Advantages'])) {
            $model->advantages = $map['Advantages'];
        }

        if (isset($map['BaseVersion'])) {
            $model->baseVersion = $map['BaseVersion'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Evidence'])) {
            if (!empty($map['Evidence'])) {
                $model->evidence = [];
                $n1 = 0;
                foreach ($map['Evidence'] as $item1) {
                    $model->evidence[$n1] = BrandKnowledgeProfileEvidence::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ExcludedMaterials'])) {
            if (!empty($map['ExcludedMaterials'])) {
                $model->excludedMaterials = [];
                $n1 = 0;
                foreach ($map['ExcludedMaterials'] as $item1) {
                    $model->excludedMaterials[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Faqs'])) {
            if (!empty($map['Faqs'])) {
                $model->faqs = [];
                $n1 = 0;
                foreach ($map['Faqs'] as $item1) {
                    $model->faqs[$n1] = BrandKnowledgeProfileFaq::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Impression'])) {
            $model->impression = BrandKnowledgeProfile::fromMap($map['Impression']);
        }

        if (isset($map['Keywords'])) {
            if (!empty($map['Keywords'])) {
                $model->keywords = [];
                $n1 = 0;
                foreach ($map['Keywords'] as $item1) {
                    $model->keywords[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Positioning'])) {
            $model->positioning = $map['Positioning'];
        }

        if (isset($map['Products'])) {
            $model->products = $map['Products'];
        }

        if (isset($map['Questions'])) {
            if (!empty($map['Questions'])) {
                $model->questions = [];
                $n1 = 0;
                foreach ($map['Questions'] as $item1) {
                    $model->questions[$n1] = BrandKnowledgeQuestion::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ReadPageIds'])) {
            if (!empty($map['ReadPageIds'])) {
                $model->readPageIds = [];
                $n1 = 0;
                foreach ($map['ReadPageIds'] as $item1) {
                    $model->readPageIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceDocumentIds'])) {
            if (!empty($map['SourceDocumentIds'])) {
                $model->sourceDocumentIds = [];
                $n1 = 0;
                foreach ($map['SourceDocumentIds'] as $item1) {
                    $model->sourceDocumentIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TargetAudience'])) {
            $model->targetAudience = $map['TargetAudience'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['UnreadPageIds'])) {
            if (!empty($map['UnreadPageIds'])) {
                $model->unreadPageIds = [];
                $n1 = 0;
                foreach ($map['UnreadPageIds'] as $item1) {
                    $model->unreadPageIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['WritingTone'])) {
            $model->writingTone = $map['WritingTone'];
        }

        return $model;
    }
}
