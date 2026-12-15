<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DtsAI\V20260401\Models\WebSearchResponseBody;

use AlibabaCloud\Dara\Model;

class searchPageScreenshots extends Model
{
    /**
     * @var string
     */
    public $dataBase64;

    /**
     * @var string
     */
    public $error;

    /**
     * @var string
     */
    public $mimeType;

    /**
     * @var int
     */
    public $pageOffset;

    /**
     * @var string
     */
    public $pageUrl;

    /**
     * @var string[]
     */
    public $resultUrls;

    /**
     * @var string
     */
    public $searchEngine;
    protected $_name = [
        'dataBase64' => 'DataBase64',
        'error' => 'Error',
        'mimeType' => 'MimeType',
        'pageOffset' => 'PageOffset',
        'pageUrl' => 'PageUrl',
        'resultUrls' => 'ResultUrls',
        'searchEngine' => 'SearchEngine',
    ];

    public function validate()
    {
        if (\is_array($this->resultUrls)) {
            Model::validateArray($this->resultUrls);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataBase64) {
            $res['DataBase64'] = $this->dataBase64;
        }

        if (null !== $this->error) {
            $res['Error'] = $this->error;
        }

        if (null !== $this->mimeType) {
            $res['MimeType'] = $this->mimeType;
        }

        if (null !== $this->pageOffset) {
            $res['PageOffset'] = $this->pageOffset;
        }

        if (null !== $this->pageUrl) {
            $res['PageUrl'] = $this->pageUrl;
        }

        if (null !== $this->resultUrls) {
            if (\is_array($this->resultUrls)) {
                $res['ResultUrls'] = [];
                $n1 = 0;
                foreach ($this->resultUrls as $item1) {
                    $res['ResultUrls'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->searchEngine) {
            $res['SearchEngine'] = $this->searchEngine;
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
        if (isset($map['DataBase64'])) {
            $model->dataBase64 = $map['DataBase64'];
        }

        if (isset($map['Error'])) {
            $model->error = $map['Error'];
        }

        if (isset($map['MimeType'])) {
            $model->mimeType = $map['MimeType'];
        }

        if (isset($map['PageOffset'])) {
            $model->pageOffset = $map['PageOffset'];
        }

        if (isset($map['PageUrl'])) {
            $model->pageUrl = $map['PageUrl'];
        }

        if (isset($map['ResultUrls'])) {
            if (!empty($map['ResultUrls'])) {
                $model->resultUrls = [];
                $n1 = 0;
                foreach ($map['ResultUrls'] as $item1) {
                    $model->resultUrls[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SearchEngine'])) {
            $model->searchEngine = $map['SearchEngine'];
        }

        return $model;
    }
}
