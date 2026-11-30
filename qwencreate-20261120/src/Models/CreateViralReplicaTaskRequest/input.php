<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskRequest\input\logoImage;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskRequest\input\otherImage;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskRequest\input\productImages;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskRequest\input\roleMaterials;

class input extends Model
{
    /**
     * @var logoImage
     */
    public $logoImage;

    /**
     * @var otherImage
     */
    public $otherImage;

    /**
     * @var productImages[]
     */
    public $productImages;

    /**
     * @var string
     */
    public $prompt;

    /**
     * @var roleMaterials[]
     */
    public $roleMaterials;

    /**
     * @var string
     */
    public $videoUrl;
    protected $_name = [
        'logoImage' => 'logoImage',
        'otherImage' => 'otherImage',
        'productImages' => 'productImages',
        'prompt' => 'prompt',
        'roleMaterials' => 'roleMaterials',
        'videoUrl' => 'videoUrl',
    ];

    public function validate()
    {
        if (null !== $this->logoImage) {
            $this->logoImage->validate();
        }
        if (null !== $this->otherImage) {
            $this->otherImage->validate();
        }
        if (\is_array($this->productImages)) {
            Model::validateArray($this->productImages);
        }
        if (\is_array($this->roleMaterials)) {
            Model::validateArray($this->roleMaterials);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->logoImage) {
            $res['logoImage'] = null !== $this->logoImage ? $this->logoImage->toArray($noStream) : $this->logoImage;
        }

        if (null !== $this->otherImage) {
            $res['otherImage'] = null !== $this->otherImage ? $this->otherImage->toArray($noStream) : $this->otherImage;
        }

        if (null !== $this->productImages) {
            if (\is_array($this->productImages)) {
                $res['productImages'] = [];
                $n1 = 0;
                foreach ($this->productImages as $item1) {
                    $res['productImages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->prompt) {
            $res['prompt'] = $this->prompt;
        }

        if (null !== $this->roleMaterials) {
            if (\is_array($this->roleMaterials)) {
                $res['roleMaterials'] = [];
                $n1 = 0;
                foreach ($this->roleMaterials as $item1) {
                    $res['roleMaterials'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->videoUrl) {
            $res['videoUrl'] = $this->videoUrl;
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
        if (isset($map['logoImage'])) {
            $model->logoImage = logoImage::fromMap($map['logoImage']);
        }

        if (isset($map['otherImage'])) {
            $model->otherImage = otherImage::fromMap($map['otherImage']);
        }

        if (isset($map['productImages'])) {
            if (!empty($map['productImages'])) {
                $model->productImages = [];
                $n1 = 0;
                foreach ($map['productImages'] as $item1) {
                    $model->productImages[$n1] = productImages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['prompt'])) {
            $model->prompt = $map['prompt'];
        }

        if (isset($map['roleMaterials'])) {
            if (!empty($map['roleMaterials'])) {
                $model->roleMaterials = [];
                $n1 = 0;
                foreach ($map['roleMaterials'] as $item1) {
                    $model->roleMaterials[$n1] = roleMaterials::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['videoUrl'])) {
            $model->videoUrl = $map['videoUrl'];
        }

        return $model;
    }
}
