<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aidge\V20260428\Models;

use AlibabaCloud\Dara\Model;

class ListingImagesGenerationRequest extends Model
{
    /**
     * @var bool
     */
    public $firstImageWhiteBackground;

    /**
     * @var string[]
     */
    public $imageUrl;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $productDescription;

    /**
     * @var string
     */
    public $productTitle;

    /**
     * @var string
     */
    public $ratio;

    /**
     * @var string[]
     */
    public $referenceImageUrl;

    /**
     * @var int
     */
    public $requestedImageCount;

    /**
     * @var string
     */
    public $resolution;

    /**
     * @var string
     */
    public $suiteType;

    /**
     * @var string
     */
    public $targetLanguage;
    protected $_name = [
        'firstImageWhiteBackground' => 'FirstImageWhiteBackground',
        'imageUrl' => 'ImageUrl',
        'mode' => 'Mode',
        'productDescription' => 'ProductDescription',
        'productTitle' => 'ProductTitle',
        'ratio' => 'Ratio',
        'referenceImageUrl' => 'ReferenceImageUrl',
        'requestedImageCount' => 'RequestedImageCount',
        'resolution' => 'Resolution',
        'suiteType' => 'SuiteType',
        'targetLanguage' => 'TargetLanguage',
    ];

    public function validate()
    {
        if (\is_array($this->imageUrl)) {
            Model::validateArray($this->imageUrl);
        }
        if (\is_array($this->referenceImageUrl)) {
            Model::validateArray($this->referenceImageUrl);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->firstImageWhiteBackground) {
            $res['FirstImageWhiteBackground'] = $this->firstImageWhiteBackground;
        }

        if (null !== $this->imageUrl) {
            if (\is_array($this->imageUrl)) {
                $res['ImageUrl'] = [];
                $n1 = 0;
                foreach ($this->imageUrl as $item1) {
                    $res['ImageUrl'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->productDescription) {
            $res['ProductDescription'] = $this->productDescription;
        }

        if (null !== $this->productTitle) {
            $res['ProductTitle'] = $this->productTitle;
        }

        if (null !== $this->ratio) {
            $res['Ratio'] = $this->ratio;
        }

        if (null !== $this->referenceImageUrl) {
            if (\is_array($this->referenceImageUrl)) {
                $res['ReferenceImageUrl'] = [];
                $n1 = 0;
                foreach ($this->referenceImageUrl as $item1) {
                    $res['ReferenceImageUrl'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestedImageCount) {
            $res['RequestedImageCount'] = $this->requestedImageCount;
        }

        if (null !== $this->resolution) {
            $res['Resolution'] = $this->resolution;
        }

        if (null !== $this->suiteType) {
            $res['SuiteType'] = $this->suiteType;
        }

        if (null !== $this->targetLanguage) {
            $res['TargetLanguage'] = $this->targetLanguage;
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
        if (isset($map['FirstImageWhiteBackground'])) {
            $model->firstImageWhiteBackground = $map['FirstImageWhiteBackground'];
        }

        if (isset($map['ImageUrl'])) {
            if (!empty($map['ImageUrl'])) {
                $model->imageUrl = [];
                $n1 = 0;
                foreach ($map['ImageUrl'] as $item1) {
                    $model->imageUrl[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['ProductDescription'])) {
            $model->productDescription = $map['ProductDescription'];
        }

        if (isset($map['ProductTitle'])) {
            $model->productTitle = $map['ProductTitle'];
        }

        if (isset($map['Ratio'])) {
            $model->ratio = $map['Ratio'];
        }

        if (isset($map['ReferenceImageUrl'])) {
            if (!empty($map['ReferenceImageUrl'])) {
                $model->referenceImageUrl = [];
                $n1 = 0;
                foreach ($map['ReferenceImageUrl'] as $item1) {
                    $model->referenceImageUrl[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestedImageCount'])) {
            $model->requestedImageCount = $map['RequestedImageCount'];
        }

        if (isset($map['Resolution'])) {
            $model->resolution = $map['Resolution'];
        }

        if (isset($map['SuiteType'])) {
            $model->suiteType = $map['SuiteType'];
        }

        if (isset($map['TargetLanguage'])) {
            $model->targetLanguage = $map['TargetLanguage'];
        }

        return $model;
    }
}
