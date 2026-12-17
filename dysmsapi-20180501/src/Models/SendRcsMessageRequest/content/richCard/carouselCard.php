<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\carouselCard\cardContents;

class carouselCard extends Model
{
    /**
     * @var cardContents[]
     */
    public $cardContents;

    /**
     * @var string
     */
    public $cardWidth;
    protected $_name = [
        'cardContents' => 'CardContents',
        'cardWidth' => 'CardWidth',
    ];

    public function validate()
    {
        if (\is_array($this->cardContents)) {
            Model::validateArray($this->cardContents);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cardContents) {
            if (\is_array($this->cardContents)) {
                $res['CardContents'] = [];
                $n1 = 0;
                foreach ($this->cardContents as $item1) {
                    $res['CardContents'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->cardWidth) {
            $res['CardWidth'] = $this->cardWidth;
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
        if (isset($map['CardContents'])) {
            if (!empty($map['CardContents'])) {
                $model->cardContents = [];
                $n1 = 0;
                foreach ($map['CardContents'] as $item1) {
                    $model->cardContents[$n1] = cardContents::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['CardWidth'])) {
            $model->cardWidth = $map['CardWidth'];
        }

        return $model;
    }
}
