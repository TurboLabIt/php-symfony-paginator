<?php
namespace TurboLabIt\PaginatorBundle\Tests;

use TurboLabIt\PaginatorBundle\Exception\PaginatorException;
use TurboLabIt\PaginatorBundle\Exception\PaginatorMissingBaseUrlException;
use TurboLabIt\PaginatorBundle\Exception\PaginatorOverflowException;
use TurboLabIt\PaginatorBundle\Service\Paginator;


class BundleTest extends BaseT
{
    const TESTED_SERVICE_FQN    = 'TurboLabIt\PaginatorBundle\Service\Paginator';
    const BASE_URL              = 'https://test.com';


    #[\Override]
    protected function getInstance()
    {
        return
            parent::getInstance()
                ->setBaseUrl(static::BASE_URL);
    }


    public function testNewInstance()
    {
        $this->assertInstanceOf(Paginator::class, new Paginator());
        $this->assertInstanceOf(Paginator::class, $this->getInstance());
    }



    public function testBuildFailureWithoutBaseUrl()
    {
        $this->expectException(PaginatorMissingBaseUrlException::class);
        (new Paginator())->build(1, 1);
    }



    public function testNullPages()
    {
        // this must be fine (page 1 of 1)
        $oPage = $this->getPages(null, 1);
        $this->checkOneOfOne($oPage);

        // these must fail due to totalPages
        $this->assertBuildFails(\TypeError::class, null, null);
        $this->assertBuildFails(\TypeError::class, 1, null);
    }


    public function testZeroPages()
    {
        // this must be fine (page 1 of 1)
        $oPage = $this->getPages(0, 1);
        $this->checkOneOfOne($oPage);

        // this must fail due to totalPages
        $this->assertBuildFails(PaginatorException::class, 0, 0);
    }


    public function testOverflowPages()
    {
        $this->assertBuildFails(PaginatorOverflowException::class, 2, 1);
        $this->assertBuildFails(PaginatorOverflowException::class, 3, 2);
    }


    public function testNegativePages()
    {
        // these must fail due to totalPages
        $this->assertBuildFails(PaginatorException::class, 0, -1);
        $this->assertBuildFails(PaginatorException::class, 1, -1);

        $this->assertBuildFails(PaginatorException::class, -1, 0);
        $this->assertBuildFails(PaginatorException::class, -1, 1);
        $this->assertBuildFails(PaginatorException::class, -1, -1);
    }


    // expectException() covers one call only: the test ends there
    protected function assertBuildFails(string $exceptionClass, ?int $currentPage, ?int $totalPages) : void
    {
        try {
            $this->getInstance()->build($currentPage, $totalPages);

        } catch(\Throwable $ex) {

            $this->assertInstanceOf($exceptionClass, $ex);
            return;
        }

        $this->fail("build(" . json_encode($currentPage) . ", " . json_encode($totalPages) . ") must fail");
    }


    public function test1Page()
    {
        // this must be fine (page 1 of 1)
        $oPage = $this->getPages(null, 1);
        $this->checkOneOfOne($oPage);

        $oPage = $this->getPages(1, 1);
        $this->checkOneOfOne($oPage);
    }
}
