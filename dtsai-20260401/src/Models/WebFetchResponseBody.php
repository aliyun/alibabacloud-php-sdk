<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DtsAI\V20260401\Models;

use AlibabaCloud\Dara\Model;

class WebFetchResponseBody extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $contentFormat;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var int
     */
    public $httpStatusCode;

    /**
     * @var string
     */
    public $imageBase64;

    /**
     * @var string
     */
    public $imageContentType;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $screenshotBase64;

    /**
     * @var string
     */
    public $screenshotContentType;

    /**
     * @var bool
     */
    public $success;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $url;

    /**
     * @var string
     */
    public $urlType;
    protected $_name = [
        'content' => 'Content',
        'contentFormat' => 'ContentFormat',
        'errorCode' => 'ErrorCode',
        'errorMessage' => 'ErrorMessage',
        'httpStatusCode' => 'HttpStatusCode',
        'imageBase64' => 'ImageBase64',
        'imageContentType' => 'ImageContentType',
        'requestId' => 'RequestId',
        'screenshotBase64' => 'ScreenshotBase64',
        'screenshotContentType' => 'ScreenshotContentType',
        'success' => 'Success',
        'title' => 'Title',
        'url' => 'Url',
        'urlType' => 'UrlType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->contentFormat) {
            $res['ContentFormat'] = $this->contentFormat;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->httpStatusCode) {
            $res['HttpStatusCode'] = $this->httpStatusCode;
        }

        if (null !== $this->imageBase64) {
            $res['ImageBase64'] = $this->imageBase64;
        }

        if (null !== $this->imageContentType) {
            $res['ImageContentType'] = $this->imageContentType;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->screenshotBase64) {
            $res['ScreenshotBase64'] = $this->screenshotBase64;
        }

        if (null !== $this->screenshotContentType) {
            $res['ScreenshotContentType'] = $this->screenshotContentType;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->url) {
            $res['Url'] = $this->url;
        }

        if (null !== $this->urlType) {
            $res['UrlType'] = $this->urlType;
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
        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['ContentFormat'])) {
            $model->contentFormat = $map['ContentFormat'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['HttpStatusCode'])) {
            $model->httpStatusCode = $map['HttpStatusCode'];
        }

        if (isset($map['ImageBase64'])) {
            $model->imageBase64 = $map['ImageBase64'];
        }

        if (isset($map['ImageContentType'])) {
            $model->imageContentType = $map['ImageContentType'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ScreenshotBase64'])) {
            $model->screenshotBase64 = $map['ScreenshotBase64'];
        }

        if (isset($map['ScreenshotContentType'])) {
            $model->screenshotContentType = $map['ScreenshotContentType'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        if (isset($map['UrlType'])) {
            $model->urlType = $map['UrlType'];
        }

        return $model;
    }
}
