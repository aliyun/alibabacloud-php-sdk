<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models\AskDlfUsageSummary;

use AlibabaCloud\Dara\Model;

class groups extends Model
{
    /**
     * @var string
     */
    public $cacheCreationTokens;

    /**
     * @var string
     */
    public $cacheMode;

    /**
     * @var string
     */
    public $cachedTokens;

    /**
     * @var string
     */
    public $date;

    /**
     * @var string
     */
    public $deploymentScope;

    /**
     * @var string
     */
    public $imageTokens;

    /**
     * @var string
     */
    public $inputTier;

    /**
     * @var string
     */
    public $inputTokens;

    /**
     * @var string
     */
    public $model;

    /**
     * @var string
     */
    public $outputTokens;

    /**
     * @var string
     */
    public $protocol;

    /**
     * @var string
     */
    public $providerRegion;

    /**
     * @var string
     */
    public $regularInputTokens;

    /**
     * @var string
     */
    public $requestCount;

    /**
     * @var string
     */
    public $sourceSystem;

    /**
     * @var string
     */
    public $textTokens;

    /**
     * @var string
     */
    public $usageScene;
    protected $_name = [
        'cacheCreationTokens' => 'cacheCreationTokens',
        'cacheMode' => 'cacheMode',
        'cachedTokens' => 'cachedTokens',
        'date' => 'date',
        'deploymentScope' => 'deploymentScope',
        'imageTokens' => 'imageTokens',
        'inputTier' => 'inputTier',
        'inputTokens' => 'inputTokens',
        'model' => 'model',
        'outputTokens' => 'outputTokens',
        'protocol' => 'protocol',
        'providerRegion' => 'providerRegion',
        'regularInputTokens' => 'regularInputTokens',
        'requestCount' => 'requestCount',
        'sourceSystem' => 'sourceSystem',
        'textTokens' => 'textTokens',
        'usageScene' => 'usageScene',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cacheCreationTokens) {
            $res['cacheCreationTokens'] = $this->cacheCreationTokens;
        }

        if (null !== $this->cacheMode) {
            $res['cacheMode'] = $this->cacheMode;
        }

        if (null !== $this->cachedTokens) {
            $res['cachedTokens'] = $this->cachedTokens;
        }

        if (null !== $this->date) {
            $res['date'] = $this->date;
        }

        if (null !== $this->deploymentScope) {
            $res['deploymentScope'] = $this->deploymentScope;
        }

        if (null !== $this->imageTokens) {
            $res['imageTokens'] = $this->imageTokens;
        }

        if (null !== $this->inputTier) {
            $res['inputTier'] = $this->inputTier;
        }

        if (null !== $this->inputTokens) {
            $res['inputTokens'] = $this->inputTokens;
        }

        if (null !== $this->model) {
            $res['model'] = $this->model;
        }

        if (null !== $this->outputTokens) {
            $res['outputTokens'] = $this->outputTokens;
        }

        if (null !== $this->protocol) {
            $res['protocol'] = $this->protocol;
        }

        if (null !== $this->providerRegion) {
            $res['providerRegion'] = $this->providerRegion;
        }

        if (null !== $this->regularInputTokens) {
            $res['regularInputTokens'] = $this->regularInputTokens;
        }

        if (null !== $this->requestCount) {
            $res['requestCount'] = $this->requestCount;
        }

        if (null !== $this->sourceSystem) {
            $res['sourceSystem'] = $this->sourceSystem;
        }

        if (null !== $this->textTokens) {
            $res['textTokens'] = $this->textTokens;
        }

        if (null !== $this->usageScene) {
            $res['usageScene'] = $this->usageScene;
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
        if (isset($map['cacheCreationTokens'])) {
            $model->cacheCreationTokens = $map['cacheCreationTokens'];
        }

        if (isset($map['cacheMode'])) {
            $model->cacheMode = $map['cacheMode'];
        }

        if (isset($map['cachedTokens'])) {
            $model->cachedTokens = $map['cachedTokens'];
        }

        if (isset($map['date'])) {
            $model->date = $map['date'];
        }

        if (isset($map['deploymentScope'])) {
            $model->deploymentScope = $map['deploymentScope'];
        }

        if (isset($map['imageTokens'])) {
            $model->imageTokens = $map['imageTokens'];
        }

        if (isset($map['inputTier'])) {
            $model->inputTier = $map['inputTier'];
        }

        if (isset($map['inputTokens'])) {
            $model->inputTokens = $map['inputTokens'];
        }

        if (isset($map['model'])) {
            $model->model = $map['model'];
        }

        if (isset($map['outputTokens'])) {
            $model->outputTokens = $map['outputTokens'];
        }

        if (isset($map['protocol'])) {
            $model->protocol = $map['protocol'];
        }

        if (isset($map['providerRegion'])) {
            $model->providerRegion = $map['providerRegion'];
        }

        if (isset($map['regularInputTokens'])) {
            $model->regularInputTokens = $map['regularInputTokens'];
        }

        if (isset($map['requestCount'])) {
            $model->requestCount = $map['requestCount'];
        }

        if (isset($map['sourceSystem'])) {
            $model->sourceSystem = $map['sourceSystem'];
        }

        if (isset($map['textTokens'])) {
            $model->textTokens = $map['textTokens'];
        }

        if (isset($map['usageScene'])) {
            $model->usageScene = $map['usageScene'];
        }

        return $model;
    }
}
