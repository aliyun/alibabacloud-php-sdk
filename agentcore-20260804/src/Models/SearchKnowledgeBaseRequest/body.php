<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseRequest\body\audios;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseRequest\body\images;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseRequest\body\tags;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseRequest\body\videos;

class body extends Model
{
    /**
     * @var audios[]
     */
    public $audios;

    /**
     * @var images[]
     */
    public $images;

    /**
     * @var string
     */
    public $mediaReturnMode;

    /**
     * @var string
     */
    public $metadataFilter;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $rankAlgorithm;

    /**
     * @var bool
     */
    public $rerank;

    /**
     * @var string
     */
    public $rerankModel;

    /**
     * @var string[]
     */
    public $resultTypes;

    /**
     * @var int
     */
    public $rrfK;

    /**
     * @var tags
     */
    public $tags;

    /**
     * @var int
     */
    public $topK;

    /**
     * @var float
     */
    public $vectorWeight;

    /**
     * @var videos[]
     */
    public $videos;
    protected $_name = [
        'audios' => 'audios',
        'images' => 'images',
        'mediaReturnMode' => 'mediaReturnMode',
        'metadataFilter' => 'metadataFilter',
        'mode' => 'mode',
        'query' => 'query',
        'rankAlgorithm' => 'rankAlgorithm',
        'rerank' => 'rerank',
        'rerankModel' => 'rerankModel',
        'resultTypes' => 'resultTypes',
        'rrfK' => 'rrfK',
        'tags' => 'tags',
        'topK' => 'topK',
        'vectorWeight' => 'vectorWeight',
        'videos' => 'videos',
    ];

    public function validate()
    {
        if (\is_array($this->audios)) {
            Model::validateArray($this->audios);
        }
        if (\is_array($this->images)) {
            Model::validateArray($this->images);
        }
        if (\is_array($this->resultTypes)) {
            Model::validateArray($this->resultTypes);
        }
        if (null !== $this->tags) {
            $this->tags->validate();
        }
        if (\is_array($this->videos)) {
            Model::validateArray($this->videos);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->audios) {
            if (\is_array($this->audios)) {
                $res['audios'] = [];
                $n1 = 0;
                foreach ($this->audios as $item1) {
                    $res['audios'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->images) {
            if (\is_array($this->images)) {
                $res['images'] = [];
                $n1 = 0;
                foreach ($this->images as $item1) {
                    $res['images'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mediaReturnMode) {
            $res['mediaReturnMode'] = $this->mediaReturnMode;
        }

        if (null !== $this->metadataFilter) {
            $res['metadataFilter'] = $this->metadataFilter;
        }

        if (null !== $this->mode) {
            $res['mode'] = $this->mode;
        }

        if (null !== $this->query) {
            $res['query'] = $this->query;
        }

        if (null !== $this->rankAlgorithm) {
            $res['rankAlgorithm'] = $this->rankAlgorithm;
        }

        if (null !== $this->rerank) {
            $res['rerank'] = $this->rerank;
        }

        if (null !== $this->rerankModel) {
            $res['rerankModel'] = $this->rerankModel;
        }

        if (null !== $this->resultTypes) {
            if (\is_array($this->resultTypes)) {
                $res['resultTypes'] = [];
                $n1 = 0;
                foreach ($this->resultTypes as $item1) {
                    $res['resultTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->rrfK) {
            $res['rrfK'] = $this->rrfK;
        }

        if (null !== $this->tags) {
            $res['tags'] = null !== $this->tags ? $this->tags->toArray($noStream) : $this->tags;
        }

        if (null !== $this->topK) {
            $res['topK'] = $this->topK;
        }

        if (null !== $this->vectorWeight) {
            $res['vectorWeight'] = $this->vectorWeight;
        }

        if (null !== $this->videos) {
            if (\is_array($this->videos)) {
                $res['videos'] = [];
                $n1 = 0;
                foreach ($this->videos as $item1) {
                    $res['videos'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['audios'])) {
            if (!empty($map['audios'])) {
                $model->audios = [];
                $n1 = 0;
                foreach ($map['audios'] as $item1) {
                    $model->audios[$n1] = audios::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['images'])) {
            if (!empty($map['images'])) {
                $model->images = [];
                $n1 = 0;
                foreach ($map['images'] as $item1) {
                    $model->images[$n1] = images::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['mediaReturnMode'])) {
            $model->mediaReturnMode = $map['mediaReturnMode'];
        }

        if (isset($map['metadataFilter'])) {
            $model->metadataFilter = $map['metadataFilter'];
        }

        if (isset($map['mode'])) {
            $model->mode = $map['mode'];
        }

        if (isset($map['query'])) {
            $model->query = $map['query'];
        }

        if (isset($map['rankAlgorithm'])) {
            $model->rankAlgorithm = $map['rankAlgorithm'];
        }

        if (isset($map['rerank'])) {
            $model->rerank = $map['rerank'];
        }

        if (isset($map['rerankModel'])) {
            $model->rerankModel = $map['rerankModel'];
        }

        if (isset($map['resultTypes'])) {
            if (!empty($map['resultTypes'])) {
                $model->resultTypes = [];
                $n1 = 0;
                foreach ($map['resultTypes'] as $item1) {
                    $model->resultTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['rrfK'])) {
            $model->rrfK = $map['rrfK'];
        }

        if (isset($map['tags'])) {
            $model->tags = tags::fromMap($map['tags']);
        }

        if (isset($map['topK'])) {
            $model->topK = $map['topK'];
        }

        if (isset($map['vectorWeight'])) {
            $model->vectorWeight = $map['vectorWeight'];
        }

        if (isset($map['videos'])) {
            if (!empty($map['videos'])) {
                $model->videos = [];
                $n1 = 0;
                foreach ($map['videos'] as $item1) {
                    $model->videos[$n1] = videos::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
