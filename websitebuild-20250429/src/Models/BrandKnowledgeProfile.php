<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeProfile extends Model
{
    /**
     * @var string
     */
    public $advantages;

    /**
     * @var BrandKnowledgeCompetitor[]
     */
    public $competitors;

    /**
     * @var string
     */
    public $customers;

    /**
     * @var BrandKnowledgeFaq[]
     */
    public $faqs;

    /**
     * @var BrandKnowledgeGaps
     */
    public $gaps;

    /**
     * @var string[]
     */
    public $identifierList;

    /**
     * @var string
     */
    public $identity;

    /**
     * @var string[]
     */
    public $keywords;

    /**
     * @var string
     */
    public $offerings;

    /**
     * @var string
     */
    public $perception;

    /**
     * @var string
     */
    public $positioning;

    /**
     * @var string
     */
    public $products;

    /**
     * @var string
     */
    public $targetAudience;

    /**
     * @var string
     */
    public $writingTone;
    protected $_name = [
        'advantages' => 'Advantages',
        'competitors' => 'Competitors',
        'customers' => 'Customers',
        'faqs' => 'Faqs',
        'gaps' => 'Gaps',
        'identifierList' => 'IdentifierList',
        'identity' => 'Identity',
        'keywords' => 'Keywords',
        'offerings' => 'Offerings',
        'perception' => 'Perception',
        'positioning' => 'Positioning',
        'products' => 'Products',
        'targetAudience' => 'TargetAudience',
        'writingTone' => 'WritingTone',
    ];

    public function validate()
    {
        if (\is_array($this->competitors)) {
            Model::validateArray($this->competitors);
        }
        if (\is_array($this->faqs)) {
            Model::validateArray($this->faqs);
        }
        if (null !== $this->gaps) {
            $this->gaps->validate();
        }
        if (\is_array($this->identifierList)) {
            Model::validateArray($this->identifierList);
        }
        if (\is_array($this->keywords)) {
            Model::validateArray($this->keywords);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->advantages) {
            $res['Advantages'] = $this->advantages;
        }

        if (null !== $this->competitors) {
            if (\is_array($this->competitors)) {
                $res['Competitors'] = [];
                $n1 = 0;
                foreach ($this->competitors as $item1) {
                    $res['Competitors'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->customers) {
            $res['Customers'] = $this->customers;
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

        if (null !== $this->gaps) {
            $res['Gaps'] = null !== $this->gaps ? $this->gaps->toArray($noStream) : $this->gaps;
        }

        if (null !== $this->identifierList) {
            if (\is_array($this->identifierList)) {
                $res['IdentifierList'] = [];
                $n1 = 0;
                foreach ($this->identifierList as $item1) {
                    $res['IdentifierList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->identity) {
            $res['Identity'] = $this->identity;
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

        if (null !== $this->offerings) {
            $res['Offerings'] = $this->offerings;
        }

        if (null !== $this->perception) {
            $res['Perception'] = $this->perception;
        }

        if (null !== $this->positioning) {
            $res['Positioning'] = $this->positioning;
        }

        if (null !== $this->products) {
            $res['Products'] = $this->products;
        }

        if (null !== $this->targetAudience) {
            $res['TargetAudience'] = $this->targetAudience;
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

        if (isset($map['Competitors'])) {
            if (!empty($map['Competitors'])) {
                $model->competitors = [];
                $n1 = 0;
                foreach ($map['Competitors'] as $item1) {
                    $model->competitors[$n1] = BrandKnowledgeCompetitor::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Customers'])) {
            $model->customers = $map['Customers'];
        }

        if (isset($map['Faqs'])) {
            if (!empty($map['Faqs'])) {
                $model->faqs = [];
                $n1 = 0;
                foreach ($map['Faqs'] as $item1) {
                    $model->faqs[$n1] = BrandKnowledgeFaq::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Gaps'])) {
            $model->gaps = BrandKnowledgeGaps::fromMap($map['Gaps']);
        }

        if (isset($map['IdentifierList'])) {
            if (!empty($map['IdentifierList'])) {
                $model->identifierList = [];
                $n1 = 0;
                foreach ($map['IdentifierList'] as $item1) {
                    $model->identifierList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Identity'])) {
            $model->identity = $map['Identity'];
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

        if (isset($map['Offerings'])) {
            $model->offerings = $map['Offerings'];
        }

        if (isset($map['Perception'])) {
            $model->perception = $map['Perception'];
        }

        if (isset($map['Positioning'])) {
            $model->positioning = $map['Positioning'];
        }

        if (isset($map['Products'])) {
            $model->products = $map['Products'];
        }

        if (isset($map['TargetAudience'])) {
            $model->targetAudience = $map['TargetAudience'];
        }

        if (isset($map['WritingTone'])) {
            $model->writingTone = $map['WritingTone'];
        }

        return $model;
    }
}
