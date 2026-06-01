<?php


namespace common\helpers;


class YoutubeHelper
{
    /**
     * получить id video (проверка являеться ли ссылкой или сразу уже айди)
     * @var string $video
     * @return string
     */
    public function getVideoId($video)
    {
        if (filter_var($video, FILTER_VALIDATE_URL)!== false) {
            return $this->_getVideoIdByUrl($video);
        } else {
            return $video;
        }
    }

    /**
     * @param $url string Video url
     * @return bool|string
     */
    protected function _getVideoIdByUrl($url)
    {
        $videoId = false;
        $url = parse_url($url);
        if (strcasecmp($url['host'], 'youtu.be') === 0)
        {
            #### (dontcare)://youtu.be/<video id>
            $videoId = substr($url['path'], 1);
        }
        elseif (strcasecmp($url['host'], 'www.youtube.com') === 0)
        {
            if (isset($url['query']))
            {
                parse_str($url['query'], $url['query']);
                if (isset($url['query']['v']))
                {
                    #### (dontcare)://www.youtube.com/(dontcare)?v=<video id>
                    $videoId = $url['query']['v'];
                }
            }
            if ($videoId == false)
            {
                $url['path'] = explode('/', substr($url['path'], 1));
                if (in_array($url['path'][0], array('e', 'embed', 'v')))
                {
                    #### (dontcare)://www.youtube.com/(whitelist)/<video id>
                    $videoId = $url['path'][1];
                }
            }
        }
        return $videoId;
    }
}