<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\carouselCard;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard;

class richCard extends Model
{
    /**
     * @var carouselCard
     */
    public $carouselCard;

    /**
     * @var standaloneCard
     */
    public $standaloneCard;
    protected $_name = [
        'carouselCard' => 'CarouselCard',
        'standaloneCard' => 'StandaloneCard',
    ];

    public function validate()
    {
        if (null !== $this->carouselCard) {
            $this->carouselCard->validate();
        }
        if (null !== $this->standaloneCard) {
            $this->standaloneCard->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->carouselCard) {
            $res['CarouselCard'] = null !== $this->carouselCard ? $this->carouselCard->toArray($noStream) : $this->carouselCard;
        }

        if (null !== $this->standaloneCard) {
            $res['StandaloneCard'] = null !== $this->standaloneCard ? $this->standaloneCard->toArray($noStream) : $this->standaloneCard;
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
        if (isset($map['CarouselCard'])) {
            $model->carouselCard = carouselCard::fromMap($map['CarouselCard']);
        }

        if (isset($map['StandaloneCard'])) {
            $model->standaloneCard = standaloneCard::fromMap($map['StandaloneCard']);
        }

        return $model;
    }
}
