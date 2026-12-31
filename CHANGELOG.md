# Changelog

## [1.9.4](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.9.3...v1.9.4) (2026-12-31)

### :bug: Fixes

* **deps:** update dependency symfony/messenger to ^7.4.28 ([f18c1ea](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/f18c1ea87d1d41d27b117318e35d1b5f01c911f8))

## [1.9.3](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.9.2...v1.9.3) (2026-12-30)

### :repeat: Chores

* **deps:** update dependency symfony/dependency-injection to ^7.4.28 ([0388d7e](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/0388d7ec3e483bd9510e0ff452e07dc114315553))

## [1.9.2](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.9.1...v1.9.2) (2026-12-30)

### :bug: Fixes

* **deps:** update dependency symfony/mailer to ^7.4.28 ([001fdb1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/001fdb184b559e76cae87b2f0d589cfa151e9062))

## [1.9.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.9.0...v1.9.1) (2026-12-30)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.28 ([ce91457](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/ce914571d5613ae1501d2c873e1e6d2412f5b98a))

## [1.9.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.8.0...v1.9.0) (2026-12-29)

### :sparkles: Features

* **messenger:** route the asset inspection too ([5cac3ee](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/5cac3ee4094edced65af9cd445101b50ac7db3fe))
* **messenger:** route the provenance work to the images queue ([d5f7207](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/d5f72071494645b6856277ca4924353bd78bacad))

## [1.8.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.7.1...v1.8.0) (2026-12-29)

### :sparkles: Features

* **deferred:** a cropped variant waits behind a neutral placeholder ([45a5f75](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/45a5f75e590a3c7828fab9abd39b543c0d63f00e))

### :repeat: Chores

* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.5.18-8.5 ([99f5e49](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/99f5e49dc905961a89d298a4bfe87fd3e6649d5d))

## [1.7.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.7.0...v1.7.1) (2026-12-27)

### :bug: Fixes

* **images:** strict check for a mask set instead of empty() ([8538f82](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/8538f82350a6a0f5bff8cef5093cfb0d0a433df3))
* **images:** no stand-in for a variant that crops or masks ([3318928](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/331892856354c98c36a47cb5c370d69367eabbce))

### :white_check_mark: Tests

* **deferred:** prove the crop case by the missing stand-in record ([1936ec4](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/1936ec4541f4ec581f6c26720026f53161bc8261))

### :repeat: Continuous Integrations

* make security scanning a gate on this Tier A repository (I-804) ([cd0a403](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/cd0a4035ae9b374fadae0f866648a7d47964040b))

### :repeat: Chores

* **deps:** update lefthook hook images ([8ce7140](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/8ce7140a018b52c11c1459d98c8ad3ba960663b6))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.4.143-8.5 ([c8ed00f](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/c8ed00f17ab12a09fce5f2212344597fdce92eef))

## [1.7.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.14...v1.7.0) (2026-12-20)

### :sparkles: Features

* defer missing image variants to the consumer ([656c3d8](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/656c3d83b70774250f81b5cecb7f8bff102633dc))

### :repeat: Continuous Integrations

* GitHub token for the mirror from OpenBao ([bffc884](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/bffc884fe56ec97e19b6898b9e5e55884a72fef0))

## [1.6.14](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.13...v1.6.14) (2026-12-16)

### :bug: Fixes

* **deps:** update dependency symfony/mime to ^7.4.27 [security] ([bf38f7b](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/bf38f7b12a6131d0fec5f85dd6609ccfb7777d55))
* **deps:** update dependency symfony/mailer to ^7.4.27 [security] ([d82bdfc](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/d82bdfc19df8fbebca2d546e8ec6a84ba2b52035))

## [1.6.13](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.12...v1.6.13) (2026-12-16)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.27 ([3897a5f](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/3897a5fa3b95ec2533bcc543d60029af331aba72))

### :repeat: Chores

* **deps:** update lefthook hook images ([1a853ed](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/1a853edb275871aa32390499db6de153dfcf5788))

## [1.6.12](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.10...v1.6.12) (2026-12-14)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.26 ([5f0603a](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/5f0603a1d33b13a9797887b9f9ebe18bfd673ac9))

### :repeat: Chores

* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.4.77-8.5 ([0f34219](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/0f34219139646fa0983a2543bc3028487b1c44f0))

## [1.6.11](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.10...v1.6.11) (2026-12-11)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.26 ([5f0603a](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/5f0603a1d33b13a9797887b9f9ebe18bfd673ac9))

## [1.6.10](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.9...v1.6.10) (2026-12-11)

### :repeat: Chores

* **deps:** update dependency symfony/dependency-injection to ^7.4.26 ([275d678](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/275d6786ed125d78834acbc7bd1e4d97ccb0a1d3))
* **deps:** update lefthook hook images ([a434182](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a434182d34a8d54923b135f2519f4ca0a6bc5d0f))

## [1.6.9](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.8...v1.6.9) (2026-12-04)

### :repeat: Chores

* **deps:** update dependency phpstan/phpstan-deprecation-rules to ^2.0.7 ([fe0a91e](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/fe0a91e73d551e29424cb53330cb163cf81e5380))

## [1.6.8](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.7...v1.6.8) (2026-12-03)

### :repeat: Chores

* **deps:** update dependency deptrac/deptrac to ^4.7.3 ([e6e7bf9](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/e6e7bf944ae80755e553bdcfb293209b58d2ed7b))
* **deps:** update lefthook hook images ([bcc49a1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/bcc49a136f3fc548a3ba518c3364b61b42fcab39))

## [1.6.7](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.6...v1.6.7) (2026-11-28)

### :repeat: Chores

* **deps:** update dependency symfony/dependency-injection to ^7.4.25 ([208e133](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/208e133efbb88a4b02517b9241db1c4158a4921a))

## [1.6.6](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.5...v1.6.6) (2026-11-26)

### :bug: Fixes

* **deps:** update dependency symfony/mailer to ^7.4.24 [security] ([444ef56](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/444ef56106e2d459681d81a7ef0a9f038693de42))
* **deps:** update composer packages to ^7.4.24 ([63720e6](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/63720e661d072fc608d4a79e45977e65c71223b4))

## [1.6.5](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.4...v1.6.5) (2026-11-25)

### :bug: Fixes

* **deps:** update composer packages ([7b10f3b](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/7b10f3b4660f76272331a717ba4a05e19a88f5a4))

## [1.6.4](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.3...v1.6.4) (2026-11-24)

### :repeat: Chores

* **deps:** update dependency phpstan/phpstan-deprecation-rules to ^2.0.6 ([735edcc](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/735edccfd6c7cd6110df2da2eeb3d6a38cfa815c))
* **deps:** update lefthook hook images ([21bd742](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/21bd742eaccc3a220418a2c8a459fe2dd401d8ca))

## [1.6.3](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.2...v1.6.3) (2026-11-21)

### :repeat: Chores

* **deps:** update dependency ergebnis/composer-normalize to ^2.58.0 ([4cacad8](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/4cacad8de405215d173f73d9ecea2b06efe0a319))

## [1.6.2](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.1...v1.6.2) (2026-11-17)

### :bug: Fixes

* **composer:** point homepage at the package page ([533d4cb](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/533d4cb042a77d038652901dc29643ee2f6d5679))

### :repeat: Chores

* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.246-8.5 ([3cdb99a](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/3cdb99a5c0633ce4d9da25d360c0a50271ed8c06))

## [1.6.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.6.0...v1.6.1) (2026-11-14)

### :repeat: Chores

* **deps:** update dependency ergebnis/composer-normalize to ^2.57.0 ([cae7e12](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/cae7e12034b4e81d8b1447c476fdb5d8a3b0d8f2))

## [1.6.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.5.0...v1.6.0) (2026-11-13)

### :sparkles: Features

* **images:** backfill the variants of images already in use ([7461f70](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/7461f70bda69bd69ade60f583f9b69fcb65c6313))

### :repeat: Chores

* **repo-templates:** sync ([bc2f6b9](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/bc2f6b94233017987b2c083b526f97c71057a7c9))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.173-8.5 ([962caf1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/962caf10bab7fb2d1d82bebc1fa2cbaa1b29e1ab))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.172-8.5 ([a1a8cca](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a1a8ccad9b476b9d0ff97abe5cee046c88b5fb4a))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.171-8.5 ([16b72cc](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/16b72cc65097a5ff73ae140a1c6b15fe1b2ba97c))

## [1.5.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.8...v1.5.0) (2026-11-08)

### :sparkles: Features

* **messenger:** add the general-purpose koh_async_cache transport ([a54a889](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a54a8893c7527a47700c0b1264b2cfef5ce5237b))

### :repeat: Chores

* **repo-templates:** sync ([837e7c8](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/837e7c8723ba1f024251833736e9da2dc5030887))
* **repo-templates:** sync ([4a93ef3](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/4a93ef35459a78b5ac7cf1cd0be6368896e4f4c8))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.150-8.5 ([c0d52f3](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/c0d52f39c947a29dbfd653f1ef9e80ec5e51b72f))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.149-8.5 ([9a262ff](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/9a262ffaaca560c2c825eda0113692e9c383e484))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.148-8.5 ([7c8dab6](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/7c8dab672d3f70c299758c4dc91a6d01dba54af7))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.147-8.5 ([9d9c81a](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/9d9c81aad402960a134a38dc4763faeec8b90143))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.146-8.5 ([ce87a85](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/ce87a85bfd1b58a85cbd8e39959002f05d2ec391))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.144-8.5 ([7724968](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/7724968ea751a2d832afd18141a6707f8fc6ffdc))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.143-8.5 ([615d4ca](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/615d4ca2a74594284b67b88c636ea2a85cd4e4da))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.142-8.5 ([4e769d9](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/4e769d9e5cb9b1f64135829f7278f355efb878cf))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.139-8.5 ([b069043](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/b069043e43e4be22fe23b81d64bc88e90505ecd5))

## [1.4.8](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.6...v1.4.8) (2026-11-06)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.23 ([46967a1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/46967a1f1394c57f6fc9e0e5a6d58f58682aff93))

### :repeat: Chores

* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.138-8.5 ([ee66df9](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/ee66df9b10031ec2f1c47d80f003a8010ddd31db))
* **deps:** update dependency registry.ole-hartwig.eu/devops/images/franken-php/ci to v3.2.137-8.5 ([3c40862](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/3c40862ad941719e98799a4ab2033bc4e5f05f8a))
* **repo-templates:** sync ([817eca6](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/817eca63dbdcbf42de40ba481ad16e823f3f242a))
* **repo-templates:** sync ([86278d1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/86278d1254287d4d2206b343ea537017c749d7fe))

## [1.4.7](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.6...v1.4.7) (2026-11-06)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.23 ([46967a1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/46967a1f1394c57f6fc9e0e5a6d58f58682aff93))

### :repeat: Chores

* **repo-templates:** sync ([817eca6](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/817eca63dbdcbf42de40ba481ad16e823f3f242a))
* **repo-templates:** sync ([86278d1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/86278d1254287d4d2206b343ea537017c749d7fe))

## [1.4.6](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.5...v1.4.6) (2026-10-30)

### :repeat: Chores

* **deps:** update dependency ergebnis/composer-normalize to ^2.56.0 ([4226d5c](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/4226d5cfe8ff305fa496cd77ecd926bb9c8bd1b6))

## [1.4.5](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.4...v1.4.5) (2026-10-29)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.22 ([3a0bd77](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/3a0bd777313b6f41caaeff662455cccced0c11ab))

## [1.4.4](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.3...v1.4.4) (2026-10-29)

### :bug: Fixes

* **deps:** update dependency symfony/mime to ^7.4.22 [security] ([528223c](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/528223cf7e15149117eccf67089b6e62f765b9c9))

### :repeat: Chores

* **repo-templates:** sync ([af9b957](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/af9b95799805a095c10ceaae25a9b4c0078f6cc5))

## [1.4.3](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.2...v1.4.3) (2026-10-18)

### :bug: Fixes

* admit PHP 8.3 and test the floor on it ([9e1227f](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/9e1227fda65b7a8e3c91d79f6ad865f92d325a27))

## [1.4.2](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.1...v1.4.2) (2026-10-17)

### :repeat: Chores

* **deps:** update dependency phpunit/phpunit to ^13.4.3 ([1396e15](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/1396e15484daac8b52081cd4ae2588f68b9dcba1))

## [1.4.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.4.0...v1.4.1) (2026-10-16)

### :bug: Fixes

* **messenger:** decode only the classes a queued message is made of ([4eba9f8](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/4eba9f8920f597255acd66ffbdc13ef50ae81ed2))

### :white_check_mark: Tests

* **functional:** stamp the hand-written queue row in UTC ([2a668bb](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/2a668bb412cfc8f12e826694a553496020f7b86b))

## [1.4.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.9...v1.4.0) (2026-10-16)

### :sparkles: Features

* **failed:** prune parked messages after a retention ([4965533](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/4965533c355cd6025ad71256eb27dc8b768497a6))

## [1.3.9](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.8...v1.3.9) (2026-10-16)

### :bug: Fixes

* **images:** queue variants only for an editor's upload within a pixel limit ([c60ade9](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/c60ade9670910f74de01efdd8e2adb462d191581))

## [1.3.8](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.7...v1.3.8) (2026-10-16)

### :bug: Fixes

* **commands:** keep the own commands off the scheduler ([b889853](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/b889853121c3ff9405b44b5198c3d6e01b4ebcfb))

## [1.3.7](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.6...v1.3.7) (2026-10-16)

### :repeat: Continuous Integrations

* drop the TER publish, Packagist is enough ([80580dd](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/80580dd735b26178bd37f5db06152726104c3ea8))
* publish releases to the TYPO3 Extension Repository ([01832f7](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/01832f7bad0f5a548340fcc41d62373078094419))

### :repeat: Chores

* **repo-templates:** sync ([a5c084c](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a5c084c57c7661dfe01cd48aa13b84d530978e9a))

## [1.3.6](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.5...v1.3.6) (2026-10-14)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.21 ([7a1f793](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/7a1f7933dd48ed4c8e9cde29ad5485be4631ab29))

## [1.3.5](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.4...v1.3.5) (2026-10-14)

### :bug: Fixes

* **deps:** update dependency symfony/doctrine-messenger to ^7.4.21 ([3956626](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/3956626091d85ce63502f46b1572ef1b26c8020c))

## [1.3.4](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.3...v1.3.4) (2026-10-13)

### :repeat: Chores

* **deps:** update dependency phpunit/phpunit to ^13.4.2 ([a899632](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a899632306655ff1752bdcee602174d167282da1))

## [1.3.3](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.2...v1.3.3) (2026-10-06)

### :repeat: Chores

* **deps:** update dependency phpunit/phpunit to ^13.4.1 ([0703f34](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/0703f34c3a291c10037abea50e912383df9f7b95))

## [1.3.2](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.1...v1.3.2) (2026-10-04)

### :repeat: Chores

* **repo-templates:** sync ([f60bf78](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/f60bf7861b03f6ea6ebbbc2970deeb3a1d640931))

## [1.3.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.3.0...v1.3.1) (2026-10-03)

### :repeat: Chores

* **deps:** update dependency phpunit/phpunit to ^13.4.0 ([5d4702f](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/5d4702ffdc70eb012d574554a709e8931455526f))

## [1.3.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.2.1...v1.3.0) (2026-10-02)

### :sparkles: Features

* commands to see, return and drop parked messages ([a667cb8](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a667cb8f9a9241ed44781302cb19212c614183bf))
* the consumer writes queue figures for Prometheus ([70870e5](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/70870e5817ddb487ee1a466ff0decf01cb1832b5))

## [1.2.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.2.0...v1.2.1) (2026-10-02)

### :bug: Fixes

* **deps:** update composer packages to ^7.4.19 ([a1546f7](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a1546f729d1c6ead69f12fa4506f10d2a907e371))

## [1.2.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.1.1...v1.2.0) (2026-10-02)

### :sparkles: Features

* learn image profiles from what the site has rendered ([5fba2a7](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/5fba2a79afe9b001626ce513538d03ce4334f571))

## [1.1.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.1.0...v1.1.1) (2026-10-02)

### :bug: Fixes

* drop ext_conf_template.txt, extension:setup cannot write settings.php ([e3cef1a](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/e3cef1a19afa104b5f65ccbab6524a9d4fce62c5))

## [1.1.0](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.0.2...v1.1.0) (2026-10-02)

### :sparkles: Features

* produce image variants after an upload or a crop change ([c78ea75](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/c78ea75ee3c8b26784b38600f1feb3210116aec5))

### :white_check_mark: Tests

* cover replace, NEW ids, gone records and the suggest command ([d5f55a2](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/d5f55a2c0387478f6d8fb41a69280c4d69fe9bc6))

## [1.0.2](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.0.1...v1.0.2) (2026-10-02)

### :bug: Fixes

* **deps:** update dependency symfony/mime to ^7.4.12 [security] ([472f133](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/472f133d67b492608228743d307b89fea7f7f591))
* **deps:** update dependency symfony/mailer to ^7.4.12 [security] ([a57dec5](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a57dec5fbd495dd391b56670859af628064541ed))

### :repeat: Chores

* **repo-templates:** sync ([a628129](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/a628129b7be61b03b8b9b8dab4c2d454fef9bba0))

## [1.0.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/compare/v1.0.0...v1.0.1) (2026-10-02)

### :bug: Fixes

* **deps:** update composer packages ([de19d21](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/de19d2178e756250969a1018b519ce2ae0b9549b))

### :repeat: Continuous Integrations

* mirror release tags to github.com/ohartwig/typo3-async ([937eb59](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/937eb592f98bccb998a85e603545456be909b218))

## [1.0.0] (2026-10-02)

### :sparkles: Features

* mails leave the request, with retries and a failure queue ([03ae49f](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/03ae49fc60b4aeef6432c3da469d724c7572e93f))

### :barber: Styles

* **tests:** PER coding style in the functional test ([1e321b1](https://git.ole-hartwig.eu/ai-ready-platform/platform/typo3-async/commit/1e321b1020b05b2fb0300327b8dc4febdbc116d0))

