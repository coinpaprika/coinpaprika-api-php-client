<?php

namespace Coinpaprika\Tests;

use Coinpaprika\Model\Coin;
use Coinpaprika\Model\Exchange;
use Coinpaprika\Model\Ico;
use Coinpaprika\Model\Search\Ico as IcoSearch;
use Coinpaprika\Model\Person;
use Coinpaprika\Model\Tag;
use Coinpaprika\Model\Ticker;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

/**
 * Class ClientTest
 *
 * @package \Coinpaprika\Tests
 *
 * @author Krzysztof Przybyszewski <kprzybyszewski@greywizard.com>
 */
abstract class AbstractTestCase extends TestCase
{
    /**
     * @return array
     */
    protected function getCoinStructure(): array
    {
        return [
            'id' => 'coin3',
            'name' => 'coin3',
            'symbol' => 'C3',
            'rank' => 3,
            'is_new' => false,
            'is_active' => true
        ];
    }

    protected function getIcoStructure(): array
    {
        return [
            'id' => 'ico1',
            'name' => 'testing ico',
            'symbol' => 'ICO',
            'on_market' => false,
            'suspended' => true,
            'status' => 'ended',
            'goal' => 1000,
            'received' => 999,
            'conditions' => [
                $this->getIcoConditionStructure(),
                array_merge($this->getIcoConditionStructure(), ['value' => false, 'comment' => 'aaa'])
            ],
            'start_date' => '2018-03-16T00:00:00Z',
            'end_date' => '2018-05-21T00:00:00Z',
            'tags_ids' => ['test-tag-1', 'test-tag-2']
        ];
    }

    protected function getIcoConditionStructure(): array
    {
        return [
            'name' => 'con1',
            'value' => true,
            'comment' => 'testing'
        ];
    }

    /**
     * @param   Coin $coin
     * @param   array $expectedResponse
     */
    protected function assertCoin(Coin $coin, array $expectedResponse): void
    {
        $this->assertEquals($expectedResponse['id'], $coin->getId());
        $this->assertEquals($expectedResponse['name'], $coin->getName());
        $this->assertEquals($expectedResponse['symbol'], $coin->getSymbol());
        $this->assertEquals($expectedResponse['rank'], $coin->getRank());
        $this->assertEquals($expectedResponse['is_new'], $coin->isNew());
        $this->assertEquals($expectedResponse['is_active'], $coin->isActive());
    }

    protected function assertIco(Ico $ico, array $expectedResponse): void
    {
        $this->assertEquals($expectedResponse['id'], $ico->getId());
        $this->assertEquals($expectedResponse['name'], $ico->getName());
        $this->assertEquals($expectedResponse['symbol'], $ico->getSymbol());
        $this->assertEquals($expectedResponse['on_market'], $ico->isOnMarket());
        $this->assertEquals($expectedResponse['suspended'], $ico->isSuspended());
        $this->assertEquals($expectedResponse['status'], $ico->getStatus());
        $this->assertEquals($expectedResponse['goal'], $ico->getGoal());
        $this->assertEquals($expectedResponse['received'], $ico->getReceived());
        $this->assertIcoCondition($ico->getConditions()[0], $expectedResponse['conditions'][0]);
        $this->assertEquals(new \DateTime($expectedResponse['start_date']), $ico->getStartDate());
        $this->assertEquals(new \DateTime($expectedResponse['end_date']), $ico->getEndDate());
        $this->assertEquals($expectedResponse['tags_ids'], $ico->getTagIds());

    }

    protected function assertIcoCondition(Ico\Condition $condition, $expectedResponse): void
    {
        $this->assertEquals($expectedResponse['name'], $condition->getName());
        $this->assertEquals($expectedResponse['value'], $condition->isValue());
        $this->assertEquals($expectedResponse['comment'], $condition->getComment());
    }

    /**
     * @return array
     */
    protected function getTickerStructure(): array
    {
        return [
            'id'        => 'my-coin',
            'name'      => 'MySuperCoin',
            'symbol'    => 'MSC',
            'rank'      => 1,
            'total_supply' => 55,
            'max_supply' => 20,
            'last_updated' => '2018-09-25T11:31:27Z',
            'quotes' => [
                'USD' => [
                    'price' => 6452.5,
                    'volume_24h' => 4173247439.75,
                    'market_cap' => 645250,
                    'percent_change_1h' => -2.4,
                    'percent_change_24h' => -0.01,
                    'percent_change_7d' => 2.55
                ],
                'BTC' => [
                    'price' => 1
                ]
            ]
        ];
    }

    /**
     * @param   Ticker $ticker
     * @param   array $expectedResponse
     */
    protected function assertTicker(Ticker $ticker, array $expectedResponse): void
    {
        $this->assertEquals($expectedResponse['id'], $ticker->getId());
        $this->assertEquals($expectedResponse['name'], $ticker->getName());
        $this->assertEquals($expectedResponse['symbol'], $ticker->getSymbol());
        $this->assertEquals($expectedResponse['rank'], $ticker->getRank());
        $this->assertSame(6452.5, $ticker->getPriceUSD());
        $this->assertSame(1.0, $ticker->getPriceBTC());
        $this->assertSame(4173247439, $ticker->getVolume24hUSD());
        $this->assertSame(645250, $ticker->getMarketCapUSD());
        $this->assertSame(100, $ticker->getCirculatingSupply());
        $this->assertSame(55, $ticker->getTotalSupply());
        $this->assertSame(20, $ticker->getMaxSupply());
        $this->assertSame(-2.4, $ticker->getPercentChange1h());
        $this->assertSame(-0.01, $ticker->getPercentChange24h());
        $this->assertSame(2.55, $ticker->getPercentChange7d());
        $this->assertSame(1537875087, $ticker->getLastUpdated());
        $this->assertSame($expectedResponse['quotes'], $ticker->getQuotes());
    }

    /**
     * @return array
     */
    protected function getExchangeStructure(): array
    {
        return [
            'id' => 'allcoin',
            'name' => 'Allcoin',
            'rank' => 30
        ];
    }

    /**
     * @param   Exchange $exchange
     * @param   array $expectedResponse
     */
    protected function assertExchange(Exchange $exchange, array $expectedResponse): void
    {
        $this->assertEquals($expectedResponse['id'], $exchange->getId());
        $this->assertEquals($expectedResponse['name'], $exchange->getName());
        $this->assertEquals($expectedResponse['rank'], $exchange->getRank());
    }

    /**
     * @return array
     */
    protected function getIcoSearchStructure(): array
    {
        return [
            'id' => 'acad-academy',
            'name' => 'Academy',
            'symbol' => 'ACAD',
            'is_new' => false
        ];
    }

    /**
     * @param   IcoSearch $ico
     * @param   array $expectedResponse
     */
    protected function assertIcoSearch(IcoSearch $ico, array $expectedResponse): void
    {
        $this->assertEquals($expectedResponse['id'], $ico->getId());
        $this->assertEquals($expectedResponse['name'], $ico->getName());
        $this->assertEquals($expectedResponse['symbol'], $ico->getSymbol());
        $this->assertEquals($expectedResponse['is_new'], $ico->isNew());
    }

    /**
     * @return array
     */
    protected function getPersonStructure(): array
    {
        return [
            'id' => 'anthony-di-iorio',
            'name' => 'Anthony Di Iorio',
            'teams_count' => 5
        ];
    }

    /**
     * @param   Person $person
     * @param   array $expectedResponse
     */
    protected function assertPerson(Person $person, array $expectedResponse): void
    {
        $this->assertEquals($expectedResponse['id'], $person->getId());
        $this->assertEquals($expectedResponse['name'], $person->getName());
        $this->assertEquals($expectedResponse['teams_count'], $person->getTeamsCount());
    }

    /**
     * @return array
     */
    protected function getTagStructure(): array
    {
        return [
            'id' => 'commerce-advertising',
            'name' => 'Commerce & Advertising',
            'coin_counter' => 50,
            'ico_counter' => 28
        ];
    }

    /**
     * @param   Tag $tag
     * @param   array $expectedResponse
     */
    protected function assertTag(Tag $tag, array $expectedResponse): void
    {
        $this->assertEquals($expectedResponse['id'], $tag->getId());
        $this->assertEquals($expectedResponse['name'], $tag->getName());
        $this->assertEquals($expectedResponse['coin_counter'], $tag->getCoinCounter());
        $this->assertEquals($expectedResponse['ico_counter'], $tag->getIcoCounter());
    }

    /**
     * @return array
     */
    protected function getSearchExpectedResponse(): array
    {
        return [
            'currencies' => [
                $this->getCoinStructure(),
                array_merge($this->getCoinStructure(), ['name' => 'bit_my_coin']),
                array_merge($this->getCoinStructure(), ['name' => 'my_bit_coin'])
            ],
            'exchanges' => [
                $this->getExchangeStructure(),
                array_merge($this->getExchangeStructure(), ['rank' => 10, 'name' => 'Bitmex'])
            ],
            'icos' => [
                $this->getIcoSearchStructure(),
                array_merge($this->getIcoSearchStructure(), ['name' => 'bitico'])
            ],
            'people' => [
                $this->getPersonStructure(),
                array_merge($this->getIcoSearchStructure(), ['name' => 'Bit Surname'])
            ],
            'tags' => [
                $this->getTagStructure()
            ]
        ];
    }

    protected function getHttpClientMockWithResponse(array $responseArray, int $httpCode = 200): MockObject
    {
        $responseBody = json_encode($responseArray);
        $responseMock = $this->createMock(ResponseInterface::class);
        $httpClientMock = $this->createMock(\GuzzleHttp\Client::class);

        $responseMock
            ->method('getBody')
            ->willReturn(Utils::streamFor($responseBody))
        ;

        $responseMock
            ->method('getStatusCode')
            ->willReturn($httpCode)
        ;

        $httpClientMock
            ->method('request')
            ->withAnyParameters()
            ->willReturn($responseMock)
        ;

        return $httpClientMock;
    }

    /**
     * Build a real Guzzle client backed by a MockHandler so tests can assert the
     * URL/query/method of the last outbound request via $mock->getLastRequest().
     *
     * @param  array  $responses  list of response bodies (arrays) or Response objects
     * @param  array  $statuses   HTTP status per response (default 200)
     * @return array{0: GuzzleClient, 1: MockHandler}
     */
    protected function makeGuzzleWithMock(array $responses, array $statuses = []): array
    {
        $queue = [];
        foreach ($responses as $i => $body) {
            if ($body instanceof Response) {
                $queue[] = $body;
                continue;
            }
            $queue[] = new Response($statuses[$i] ?? 200, [], json_encode($body));
        }

        $mock = new MockHandler($queue);
        $stack = HandlerStack::create($mock);

        return [new GuzzleClient(['handler' => $stack]), $mock];
    }
}
